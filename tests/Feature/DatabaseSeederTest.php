<?php

use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoParkDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use LogicException;

uses(RefreshDatabase::class);

test('database seeder creates complete demo data without duplicates', function () {
    $this->travelTo('2026-12-03 10:00:00');

    User::factory()->create([
        'name' => 'Nama Lama',
        'email' => 'test@example.com',
        'role' => 'pengunjung',
    ]);

    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(User::count())->toBe(4)
        ->and(Product::count())->toBe(3)
        ->and(User::whereIn('email', [
            'test@example.com',
            'petugas@example.test',
            'pengunjung@example.test',
            'pengunjung2@example.test',
        ])->count())->toBe(4)
        ->and(User::where('role', 'admin')->exists())->toBeTrue()
        ->and(User::where('role', 'petugas')->exists())->toBeTrue()
        ->and(User::where('role', 'pengunjung')->count())->toBe(2)
        ->and(User::where('email', 'test@example.com')->value('name'))->toBe('Admin')
        ->and(User::where('email', 'petugas@example.test')->value('name'))->toBe('Petugas')
        ->and(User::where('email', 'pengunjung@example.test')->value('name'))->toBe('Pengunjung A')
        ->and(User::where('email', 'pengunjung2@example.test')->value('name'))->toBe('Pengunjung B')
        ->and(Hash::check('password', User::where('email', 'test@example.com')->value('password')))->toBeTrue();

    foreach (['tiket_umum', 'paket_rombongan', 'paket_sekolah'] as $category) {
        expect(Product::where('category', $category)->exists())->toBeTrue();
    }

    expect(Product::where('category', 'paket_rombongan')->value('min_quantity'))->toBe(10)
        ->and(Product::where('category', 'paket_sekolah')->value('min_quantity'))->toBe(30)
        ->and((int) Product::where('category', 'paket_rombongan')->value('price_weekday'))->toBe(25000)
        ->and((int) Product::where('category', 'paket_rombongan')->value('price_holiday'))->toBe(30000)
        ->and((int) Product::where('category', 'paket_sekolah')->value('price_weekday'))->toBe(20000)
        ->and((int) Product::where('category', 'paket_sekolah')->value('price_holiday'))->toBe(25000);

    $this->assertDatabaseCount('daily_quotas', 64);
    $this->assertDatabaseCount('holidays', 2);
    $this->assertDatabaseCount('school_requests', 4);
    $this->assertDatabaseCount('school_request_logs', 9);
    $this->assertDatabaseCount('orders', 6);
    $this->assertDatabaseCount('order_status_logs', 11);
    $this->assertDatabaseCount('payments', 6);
    $this->assertDatabaseCount('payment_webhook_logs', 1);
    $this->assertDatabaseCount('e_tickets', 2);
    $this->assertDatabaseCount('notifications', 7);
    $this->assertDatabaseCount('faqs', 3);
    $this->assertDatabaseCount('site_settings', 3);

    $this->assertDatabaseHas('daily_quotas', ['visit_date' => '2026-12-03', 'quota' => 100, 'booked' => 0]);
    $this->assertDatabaseHas('daily_quotas', ['visit_date' => '2027-01-31', 'quota' => 100, 'booked' => 0]);
    $this->assertDatabaseHas('daily_quotas', ['visit_date' => '2027-01-15', 'booked' => 2]);
    $this->assertDatabaseHas('orders', [
        'booking_code' => 'DEMO-ORDER-PENDING-001',
        'status' => 'menunggu_pembayaran',
    ]);
    $this->assertDatabaseHas('payments', [
        'midtrans_order_id' => 'DEMO-ORDER-PAID-001',
        'status' => 'berhasil',
        'verification_type' => 'manual',
    ]);
    $this->assertDatabaseHas('e_tickets', [
        'qr_token' => 'DEMO-QR-UNUSED-001',
        'status' => 'belum_dipakai',
    ]);
    $this->assertDatabaseHas('payment_webhook_logs', [
        'midtrans_transaction_id' => 'DEMO-INVALID-SIGNATURE-001',
        'signature_valid' => false,
    ]);

    $approvedSchoolRequestId = DB::table('school_requests')
        ->where('school_name', 'SMP Contoh Rumpin')
        ->value('id');

    $this->assertDatabaseHas('orders', [
        'booking_code' => 'DEMO-ORDER-SCHOOL-001',
        'school_request_id' => $approvedSchoolRequestId,
    ]);
});

test('database seeder refuses to create demo credentials outside local and testing', function () {
    $this->app['env'] = 'production';

    expect(fn () => (new DatabaseSeeder)->run())
        ->toThrow(LogicException::class, 'Demo data can only be seeded in local or testing environments.');

    expect(fn () => (new DemoParkDataSeeder)->run())
        ->toThrow(LogicException::class, 'Demo data can only be seeded in local or testing environments.');
});
