<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a visitor can open the login form', function () {
    $this->get('/login')->assertSuccessful();
});

test('a visitor can log in with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'dewi@example.test',
        'password' => 'visitor-password',
        'role' => 'pengunjung',
    ]);

    $this->post('/login', [
        'email' => 'dewi@example.test',
        'password' => 'visitor-password',
    ])->assertRedirect('/');

    $this->assertAuthenticatedAs($user);
});

test('login requires an email and password', function () {
    $this->from('/login')->post('/login', [])->assertSessionHasErrors(['email', 'password']);
});

test('invalid credentials show a generic login error', function () {
    $user = User::factory()->create([
        'email' => 'dewi@example.test',
        'password' => 'visitor-password',
    ]);

    $response = $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertInvalid(['email' => 'Email atau password tidak cocok.']);
    $this->assertGuest();
});

dataset('non-visitor login roles', [
    'petugas' => ['petugas'],
    'admin' => ['admin'],
]);

test('staff accounts cannot use visitor login', function (string $role) {
    $user = User::factory()->create([
        'email' => 'staff@example.test',
        'password' => 'staff-password',
        'role' => $role,
    ]);

    $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'staff-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
})->with('non-visitor login roles');

test('a guest cannot log out', function () {
    $this->post('/logout')->assertRedirect('/login');
});

test('a logged-in visitor can log out', function () {
    $this->actingAs(User::factory()->create())
        ->post('/logout')
        ->assertRedirect('/');

    $this->assertGuest();
});

test('login attempts are limited by normalized email and ip address', function () {
    foreach (range(1, 5) as $_) {
        $this->from('/login')->post('/login', [
            'email' => 'Dewi@example.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }

    $this->from('/login')->post('/login', [
        'email' => 'another@example.test',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->post('/login', [
        'email' => 'dewi@example.test',
        'password' => 'wrong-password',
    ])->assertTooManyRequests();
});
