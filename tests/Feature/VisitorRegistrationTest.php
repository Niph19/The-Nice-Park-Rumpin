<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('a visitor can open the registration form', function () {
    $this->get('/register')->assertSuccessful();
});

test('a visitor can register with a hashed password and pengunjung role', function () {
    $this->post('/register', [
        'name' => 'Dewi Lestari',
        'email' => 'dewi@example.test',
        'phone' => '081234567890',
        'password' => 'visitor-password',
    ])->assertRedirect();

    $user = User::where('email', 'dewi@example.test')->firstOrFail();

    expect($user->name)->toBe('Dewi Lestari')
        ->and($user->phone)->toBe('081234567890')
        ->and($user->role)->toBe('pengunjung')
        ->and(Hash::check('visitor-password', $user->password))->toBeTrue();
});

test('registration requires name email phone and password and validates email format', function () {
    $this->post('/register', [
        'email' => 'not-an-email',
    ])->assertSessionHasErrors(['name', 'email', 'phone', 'password']);
});

dataset('existing account roles', [
    'visitor' => ['pengunjung'],
    'staff' => ['petugas'],
    'admin' => ['admin'],
]);

test('a visitor cannot register an email already used by an account', function (string $role) {
    User::factory()->create([
        'email' => 'taken@example.test',
        'role' => $role,
    ]);

    $this->post('/register', [
        'name' => 'Another Visitor',
        'email' => 'taken@example.test',
        'phone' => '081234567890',
        'password' => 'visitor-password',
    ])->assertSessionHasErrors('email');
})->with('existing account roles');
