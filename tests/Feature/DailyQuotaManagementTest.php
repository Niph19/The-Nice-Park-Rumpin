<?php

use App\Models\User;
use App\Services\DailyQuotaService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

dataset('non-admin quota roles', ['pengunjung', 'petugas']);

test('only admins can access daily quota management', function (string $role) {
    $this->actingAs(User::factory()->create(['role' => $role]))
        ->get('/management/quotas')
        ->assertForbidden();
})->with('non-admin quota roles');

test('a guest is redirected from daily quota management', function () {
    $this->get('/management/quotas')->assertRedirect('/management/login');
});

test('an admin can configure one daily quota for a date', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->post('/management/quotas', [
            'visit_date' => '2027-01-15',
            'quota' => 120,
        ])
        ->assertRedirect('/management/quotas');

    $quota = DB::table('daily_quotas')->where('visit_date', '2027-01-15')->first();

    expect($quota)->not->toBeNull()
        ->and((int) $quota->quota)->toBe(120)
        ->and((int) $quota->booked)->toBe(0)
        ->and((bool) $quota->is_closed)->toBeFalse();
});

test('quota configuration rejects duplicate dates and invalid capacities', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']));

    DB::table('daily_quotas')->insert([
        'visit_date' => '2027-01-15',
        'quota' => 120,
        'booked' => 0,
        'is_closed' => false,
    ]);

    $this->from('/management/quotas')->post('/management/quotas', [
        'visit_date' => '2027-01-15',
        'quota' => 100,
    ])->assertSessionHasErrors('visit_date');

    $this->from('/management/quotas')->post('/management/quotas', [
        'visit_date' => '2027-01-16',
        'quota' => -1,
    ])->assertSessionHasErrors('quota');
});

test('the database rejects booked capacity above quota on insert and update', function () {
    expect(fn () => DB::table('daily_quotas')->insert([
        'visit_date' => '2027-01-15',
        'quota' => 10,
        'booked' => 11,
        'is_closed' => false,
    ]))->toThrow(QueryException::class);

    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-01-16',
        'quota' => 10,
        'booked' => 10,
        'is_closed' => false,
    ]);

    expect(fn () => DB::table('daily_quotas')->where('id', $quotaId)->update(['booked' => 11]))
        ->toThrow(QueryException::class);

    expect((int) DB::table('daily_quotas')->where('id', $quotaId)->value('booked'))->toBe(10);
});

test('an admin can close a configured date with a reason', function () {
    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-01-15',
        'quota' => 120,
        'booked' => 0,
        'is_closed' => false,
    ]);

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->put('/management/quotas/'.$quotaId, [
            'visit_date' => '2027-01-15',
            'quota' => 120,
            'is_closed' => true,
            'close_reason' => 'Pemeliharaan taman',
        ])
        ->assertRedirect('/management/quotas');

    $quota = DB::table('daily_quotas')->find($quotaId);

    expect((bool) $quota->is_closed)->toBeTrue()
        ->and($quota->close_reason)->toBe('Pemeliharaan taman');
});

test('an admin cannot lower capacity below the amount already booked', function () {
    $quotaId = DB::table('daily_quotas')->insertGetId([
        'visit_date' => '2027-01-15',
        'quota' => 120,
        'booked' => 10,
        'is_closed' => false,
    ]);

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->from('/management/quotas')
        ->put('/management/quotas/'.$quotaId, [
            'visit_date' => '2027-01-15',
            'quota' => 9,
            'is_closed' => false,
            'close_reason' => null,
        ])
        ->assertSessionHasErrors('quota');

    expect((int) DB::table('daily_quotas')->where('id', $quotaId)->value('quota'))->toBe(120);
});

test('reservation increments booked without creating another quota row', function () {
    DB::table('daily_quotas')->insert([
        'visit_date' => '2027-01-15',
        'quota' => 120,
        'booked' => 10,
        'is_closed' => false,
    ]);

    app(DailyQuotaService::class)->reserve('2027-01-15', 15);

    expect((int) DB::table('daily_quotas')->where('visit_date', '2027-01-15')->value('booked'))->toBe(25)
        ->and(DB::table('daily_quotas')->count())->toBe(1);
});

test('reservation rejects a date with no configured quota and never creates a row', function () {
    expect(fn () => app(DailyQuotaService::class)->reserve('2027-01-15', 1))
        ->toThrow(ValidationException::class);

    expect(DB::table('daily_quotas')->count())->toBe(0);
});

test('reservation rejects a closed date without changing booked capacity', function () {
    DB::table('daily_quotas')->insert([
        'visit_date' => '2027-01-15',
        'quota' => 120,
        'booked' => 10,
        'is_closed' => true,
    ]);

    expect(fn () => app(DailyQuotaService::class)->reserve('2027-01-15', 1))
        ->toThrow(ValidationException::class);

    expect((int) DB::table('daily_quotas')->value('booked'))->toBe(10);
});

test('reservation rejects a full date without overselling', function () {
    DB::table('daily_quotas')->insert([
        'visit_date' => '2027-01-15',
        'quota' => 10,
        'booked' => 8,
        'is_closed' => false,
    ]);

    expect(fn () => app(DailyQuotaService::class)->reserve('2027-01-15', 3))
        ->toThrow(ValidationException::class);

    expect((int) DB::table('daily_quotas')->value('booked'))->toBe(8);
});

test('reservation rejects a non-positive quantity', function () {
    DB::table('daily_quotas')->insert([
        'visit_date' => '2027-01-15',
        'quota' => 10,
        'booked' => 0,
        'is_closed' => false,
    ]);

    expect(fn () => app(DailyQuotaService::class)->reserve('2027-01-15', 0))
        ->toThrow(ValidationException::class);
});

test('reservation rejects past visit dates', function () {
    $pastDate = today()->subDay()->toDateString();

    DB::table('daily_quotas')->insert([
        'visit_date' => $pastDate,
        'quota' => 10,
        'booked' => 0,
        'is_closed' => false,
    ]);

    expect(fn () => app(DailyQuotaService::class)->reserve($pastDate, 1))
        ->toThrow(ValidationException::class);

    expect((int) DB::table('daily_quotas')->where('visit_date', $pastDate)->value('booked'))->toBe(0);
});

test('quota management page exposes the Indonesian and English language toggle', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get('/management/quotas')
        ->assertSuccessful()
        ->assertSee('id="language-toggle"', false)
        ->assertSee('data-en="Daily visit quotas"', false)
        ->assertSee('data-en="Visitor capacity"', false);
});
