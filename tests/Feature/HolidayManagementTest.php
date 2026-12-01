<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

dataset('non-admin holiday roles', ['pengunjung', 'petugas']);

test('only admins can manage national holidays', function (string $role) {
    $this->actingAs(User::factory()->create(['role' => $role]))
        ->get('/management/holidays')
        ->assertForbidden();
})->with('non-admin holiday roles');

test('a guest is redirected from national holiday management', function () {
    $this->get('/management/holidays')->assertRedirect('/management/login');
});

test('an admin can add a national holiday', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->post('/management/holidays', [
            'holiday_date' => '2027-01-01',
            'name' => 'Tahun Baru',
        ])
        ->assertRedirect('/management/holidays');

    $holiday = DB::table('holidays')->where('holiday_date', '2027-01-01')->first();

    expect($holiday)->not->toBeNull()
        ->and($holiday->name)->toBe('Tahun Baru');
});

test('holiday creation rejects duplicate dates and invalid fields', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']));

    DB::table('holidays')->insert([
        'holiday_date' => '2027-01-01',
        'name' => 'Tahun Baru',
    ]);

    $this->from('/management/holidays')->post('/management/holidays', [
        'holiday_date' => '2027-01-01',
        'name' => 'Tanggal ganda',
    ])->assertSessionHasErrors('holiday_date');

    $this->from('/management/holidays')->post('/management/holidays', [
        'holiday_date' => 'not-a-date',
        'name' => str_repeat('x', 256),
    ])->assertSessionHasErrors(['holiday_date', 'name']);
});

test('an admin can update and remove a national holiday', function () {
    $holidayId = DB::table('holidays')->insertGetId([
        'holiday_date' => '2027-01-01',
        'name' => 'Tahun Baru',
    ]);

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->put('/management/holidays/'.$holidayId, [
            'holiday_date' => '2027-01-02',
            'name' => 'Cuti bersama',
        ])
        ->assertRedirect('/management/holidays');

    expect(DB::table('holidays')->where('id', $holidayId)->value('holiday_date'))->toBe('2027-01-02')
        ->and(DB::table('holidays')->where('id', $holidayId)->value('name'))->toBe('Cuti bersama');

    $this->delete('/management/holidays/'.$holidayId)
        ->assertRedirect('/management/holidays');

    expect(DB::table('holidays')->where('id', $holidayId)->exists())->toBeFalse();
});
