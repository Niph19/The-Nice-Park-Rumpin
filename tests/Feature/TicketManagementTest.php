<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

function createTicketManagementTestProduct(array $overrides = []): int
{
    return DB::table('products')->insertGetId(array_merge([
        'category' => 'tiket_umum',
        'name' => 'Tiket Hari Biasa',
        'description' => 'Tiket masuk taman.',
        'price_weekday' => 30000,
        'price_holiday' => 35000,
        'is_active' => true,
    ], $overrides));
}

dataset('non-admin ticket roles', ['petugas', 'pengunjung']);

test('only admins can view the ticket list and it excludes non-ticket products', function () {
    createTicketManagementTestProduct(['name' => 'Tiket untuk Daftar']);
    createTicketManagementTestProduct([
        'category' => 'paket_rombongan',
        'name' => 'Paket yang Tidak Ditampilkan',
    ]);

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get('/management/tickets')
        ->assertSuccessful()
        ->assertSee('Tiket untuk Daftar')
        ->assertDontSee('Paket yang Tidak Ditampilkan');
});

test('a guest is redirected to management login from ticket management', function () {
    $this->get('/management/tickets')->assertRedirect('/management/login');
});

test('petugas and visitors cannot list or change tickets', function (string $role) {
    $ticketId = createTicketManagementTestProduct();
    $user = User::factory()->create(['role' => $role]);

    $this->actingAs($user)
        ->get('/management/tickets')
        ->assertForbidden();

    $this->post('/management/tickets', [
        'name' => 'Tidak Boleh Dibuat',
        'description' => 'Tidak boleh tersimpan.',
        'price_weekday' => 30000,
        'price_holiday' => 35000,
    ])->assertForbidden();

    $this->put('/management/tickets/'.$ticketId, [
        'name' => 'Tidak Boleh Diubah',
        'description' => 'Tidak boleh berubah.',
        'price_weekday' => 1,
        'price_holiday' => 2,
        'is_active' => false,
    ])->assertForbidden();

    $this->delete('/management/tickets/'.$ticketId)->assertForbidden();

    expect(DB::table('products')->where('id', $ticketId)->value('name'))->toBe('Tiket Hari Biasa')
        ->and(DB::table('products')->where('name', 'Tidak Boleh Dibuat')->exists())->toBeFalse();
})->with('non-admin ticket roles');

test('an admin can create an active general ticket with weekday and holiday prices', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->post('/management/tickets', [
            'name' => 'Tiket Akhir Pekan',
            'description' => 'Tiket masuk akhir pekan.',
            'price_weekday' => 30000,
            'price_holiday' => 40000,
            'category' => 'paket_rombongan',
        ])
        ->assertRedirect('/management/tickets');

    $ticket = DB::table('products')->where('name', 'Tiket Akhir Pekan')->first();

    expect($ticket)->not->toBeNull()
        ->and($ticket->category)->toBe('tiket_umum')
        ->and($ticket->description)->toBe('Tiket masuk akhir pekan.')
        ->and((float) $ticket->price_weekday)->toBe(30000.0)
        ->and((float) $ticket->price_holiday)->toBe(40000.0)
        ->and((bool) $ticket->is_active)->toBeTrue();
});

test('ticket creation requires its name description and prices', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->from('/management/tickets/create')
        ->post('/management/tickets', [])
        ->assertSessionHasErrors(['name', 'description', 'price_weekday', 'price_holiday']);
});

test('ticket creation rejects invalid and negative prices', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->from('/management/tickets/create')
        ->post('/management/tickets', [
            'name' => 'Tiket Tidak Valid',
            'description' => 'Harga harus valid.',
            'price_weekday' => 'bukan angka',
            'price_holiday' => -1,
        ])
        ->assertSessionHasErrors(['price_weekday', 'price_holiday']);
});

test('ticket creation rejects prices with more than two decimal places', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->from('/management/tickets/create')
        ->post('/management/tickets', [
            'name' => 'Tiket Presisi Berlebih',
            'description' => 'Harga dengan skala desimal tidak valid.',
            'price_weekday' => '30000.001',
            'price_holiday' => '35000.00',
        ])
        ->assertSessionHasErrors('price_weekday');
});

test('ticket creation rejects prices above the decimal 12,2 maximum', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->from('/management/tickets/create')
        ->post('/management/tickets', [
            'name' => 'Tiket Harga Terlalu Tinggi',
            'description' => 'Harga melebihi batas kolom.',
            'price_weekday' => '10000000000.00',
            'price_holiday' => '35000.00',
        ])
        ->assertSessionHasErrors('price_weekday');
});

test('an admin can update ticket fields and status without changing its category', function () {
    $ticketId = createTicketManagementTestProduct();

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->put('/management/tickets/'.$ticketId, [
            'name' => 'Nama Tiket Baru',
            'description' => 'Deskripsi tiket terbaru.',
            'price_weekday' => 32000,
            'price_holiday' => 42000,
            'is_active' => false,
            'category' => 'paket_sekolah',
        ])
        ->assertRedirect('/management/tickets');

    $ticket = DB::table('products')->find($ticketId);

    expect($ticket->name)->toBe('Nama Tiket Baru')
        ->and($ticket->description)->toBe('Deskripsi tiket terbaru.')
        ->and((float) $ticket->price_weekday)->toBe(32000.0)
        ->and((float) $ticket->price_holiday)->toBe(42000.0)
        ->and((bool) $ticket->is_active)->toBeFalse()
        ->and($ticket->category)->toBe('tiket_umum');
});

test('an admin can delete a ticket that is not used by an order or school request', function () {
    $ticketId = createTicketManagementTestProduct();

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->delete('/management/tickets/'.$ticketId)
        ->assertRedirect('/management/tickets');

    expect(DB::table('products')->where('id', $ticketId)->exists())->toBeFalse();
});

dataset('ticket reference tables', ['orders', 'school_requests']);

dataset('package types and approved terms', [
    'group' => ['paket_rombongan', 10, 25000, 30000],
    'school' => ['paket_sekolah', 30, 20000, 25000],
]);

test('an admin can create packages with approved minimums and per-participant prices', function (string $category, int $minimum, int $weekday, int $holiday) {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->post('/management/packages', [
            'category' => $category,
            'name' => 'Paket '.$category,
            'description' => 'Akses mengikuti kebijakan tiket masuk umum.',
            'terms_and_conditions' => 'Pemesanan sesuai kapasitas.',
            'price_weekday' => $weekday,
            'price_holiday' => $holiday,
            'min_quantity' => 1,
        ])->assertRedirect('/management/packages');

    $package = DB::table('products')->where('name', 'Paket '.$category)->first();
    expect($package->category)->toBe($category)
        ->and((int) $package->min_quantity)->toBe($minimum)
        ->and((int) $package->price_weekday)->toBe($weekday)
        ->and((int) $package->price_holiday)->toBe($holiday)
        ->and($package->terms_and_conditions)->toBe('Pemesanan sesuai kapasitas.');
})->with('package types and approved terms');

test('only admins can manage packages and general ticket prices remain unchanged', function () {
    $ticketId = createTicketManagementTestProduct(['price_weekday' => 30000, 'price_holiday' => 35000]);

    $this->actingAs(User::factory()->create(['role' => 'petugas']))
        ->get('/management/packages')->assertForbidden();

    expect((int) DB::table('products')->where('id', $ticketId)->value('price_weekday'))->toBe(30000)
        ->and((int) DB::table('products')->where('id', $ticketId)->value('price_holiday'))->toBe(35000);
});

test('an admin deactivates a ticket referenced by an order or school request instead of deleting it', function (string $table) {
    $ticketId = createTicketManagementTestProduct();

    if ($table === 'orders') {
        $user = User::factory()->create();
        $quotaId = DB::table('daily_quotas')->insertGetId([
            'visit_date' => now()->toDateString(), 'quota' => 10, 'booked' => 1, 'is_closed' => false,
        ]);
        DB::table('orders')->insert([
            'booking_code' => 'TNP-REFERENCE', 'user_id' => $user->id, 'product_id' => $ticketId,
            'daily_quota_id' => $quotaId, 'quantity' => 1, 'unit_price' => 30000,
            'total_amount' => 30000, 'status' => 'menunggu_pembayaran',
            'created_at' => now(), 'updated_at' => now(),
        ]);
    } else {
        $user = User::factory()->create();
        DB::table($table)->insert([
            'user_id' => $user->id,
            'product_id' => $ticketId,
            'school_name' => 'SMP Contoh',
            'pic_name' => 'Budi',
            'contact_phone' => '081234567890',
            'visit_date' => now()->addDay()->toDateString(),
            'participant_count' => 30,
            'status' => 'diajukan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->delete('/management/tickets/'.$ticketId)
        ->assertRedirect('/management/tickets');

    expect(DB::table('products')->where('id', $ticketId)->exists())->toBeTrue()
        ->and((bool) DB::table('products')->where('id', $ticketId)->value('is_active'))->toBeFalse();
})->with('ticket reference tables');
