<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

dataset('management roles', ['petugas', 'admin']);

test('a guest can open the management login form', function () {
    $this->get('/management/login')->assertSuccessful();
});

test('management accounts can log in through the management login endpoint', function (string $role) {
    $user = User::factory()->create([
        'email' => $role.'@example.test',
        'password' => 'staff-password',
        'role' => $role,
    ]);

    $this->post('/management/login', [
        'email' => $user->email,
        'password' => 'staff-password',
    ])->assertRedirect('/management');

    $this->assertAuthenticatedAs($user);
})->with('management roles');

test('a visitor cannot use management login and receives a generic error', function () {
    $visitor = User::factory()->create([
        'email' => 'visitor@example.test',
        'password' => 'visitor-password',
        'role' => 'pengunjung',
    ]);

    $this->from('/management/login')->post('/management/login', [
        'email' => $visitor->email,
        'password' => 'visitor-password',
    ])->assertInvalid(['email' => 'Email atau password tidak cocok.']);

    $this->assertGuest();
});

test('staff and admins can access the management area', function (string $role) {
    $this->actingAs(User::factory()->create(['role' => $role]))
        ->get('/management')
        ->assertSuccessful();
})->with('management roles');

test('a visitor is forbidden from the management area', function () {
    $this->actingAs(User::factory()->create(['role' => 'pengunjung']))
        ->get('/management')
        ->assertForbidden();
});

test('a guest is redirected to management login from the management area', function () {
    $this->get('/management')->assertRedirect('/management/login');
});

test('role middleware can restrict an endpoint to admins', function () {
    Route::middleware(['auth', 'role:admin'])->get('/_test/admin-only', fn () => response()->noContent());

    $this->actingAs(User::factory()->create(['role' => 'petugas']))
        ->get('/_test/admin-only')
        ->assertForbidden();

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get('/_test/admin-only')
        ->assertNoContent();
});
