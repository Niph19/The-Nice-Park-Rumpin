<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('an anonymous visitor can open a month calendar with navigation', function () {
    $this->travelTo(now()->setDate(2027, 1, 1));

    $response = $this->get('/calendar?month=2027-01')->assertSuccessful();

    $response->assertSee('data-date="2027-01-01"', false)
        ->assertSee('data-en="January 2027"', false)
        ->assertSee('month=2026-12')
        ->assertSee('month=2027-02');
});

test('calendar marks available closed full past and unconfigured dates without creating quota rows', function () {
    $this->travelTo(now()->setDate(2027, 1, 2));

    DB::table('daily_quotas')->insert([
        ['visit_date' => '2027-01-01', 'quota' => 100, 'booked' => 0, 'is_closed' => false, 'close_reason' => null],
        ['visit_date' => '2027-01-10', 'quota' => 100, 'booked' => 35, 'is_closed' => false, 'close_reason' => null],
        ['visit_date' => '2027-01-11', 'quota' => 100, 'booked' => 20, 'is_closed' => true, 'close_reason' => 'Pemeliharaan'],
        ['visit_date' => '2027-01-12', 'quota' => 10, 'booked' => 10, 'is_closed' => false, 'close_reason' => null],
    ]);

    DB::table('holidays')->insert([
        'holiday_date' => '2027-01-10',
        'name' => 'Hari Libur Demonstrasi',
    ]);

    $response = $this->get('/calendar?month=2027-01')
        ->assertSuccessful()
        ->assertSee('Hari Libur Demonstrasi')
        ->assertSee('data-date="2027-01-10" data-status="available" data-selected="false" data-remaining="65"', false)
        ->assertSee('href="'.e(route('calendar.index', ['month' => '2027-01', 'date' => '2027-01-10'])).'" data-date=', false);

    foreach ([
        '2027-01-01' => 'past',
        '2027-01-11' => 'closed',
        '2027-01-12' => 'full',
        '2027-01-13' => 'unconfigured',
    ] as $date => $status) {
        $response->assertSee('data-date="'.$date.'" data-status="'.$status.'" data-selected="false" aria-disabled="true"', false);
    }

    expect(DB::table('daily_quotas')->count())->toBe(4);
});

test('calendar ignores a requested selection when the date is unavailable', function () {
    $this->travelTo(now()->setDate(2027, 1, 1));

    DB::table('daily_quotas')->insert([
        'visit_date' => '2027-01-10',
        'quota' => 10,
        'booked' => 10,
        'is_closed' => false,
    ]);

    $response = $this->get('/calendar?month=2027-01&date=2027-01-10')->assertSuccessful();

    $response->assertDontSee('data-selected="true"', false);
});
