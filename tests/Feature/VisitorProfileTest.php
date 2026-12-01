<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('a guest cannot view the visitor profile', function () {
    $this->get('/profile')->assertRedirect(route('login'));
});

test('a visitor can view their current profile', function () {
    $user = User::factory()->create([
        'name' => 'Dewi Lestari',
        'email' => 'dewi@example.test',
        'phone' => '081234567890',
    ]);

    $this->actingAs($user)
        ->get('/profile')
        ->assertSuccessful()
        ->assertSee('Dewi Lestari')
        ->assertSee('dewi@example.test')
        ->assertSee('081234567890');
});

test('a visitor can update their personal data without changing their role', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch('/profile', [
            'name' => 'Dewi Lestari',
            'email' => $user->email,
            'phone' => '081298765432',
            'role' => 'admin',
        ])
        ->assertRedirect('/profile');

    expect($user->refresh()->only(['name', 'email', 'phone', 'role']))
        ->toMatchArray([
            'name' => 'Dewi Lestari',
            'email' => $user->email,
            'phone' => '081298765432',
            'role' => 'pengunjung',
        ]);
});

test('a visitor cannot change their email to another users email', function () {
    $user = User::factory()->create(['email' => 'dewi@example.test']);
    User::factory()->create(['email' => 'another@example.test']);

    $this->actingAs($user)
        ->patch('/profile', [
            'name' => $user->name,
            'email' => 'another@example.test',
            'phone' => $user->phone,
        ])
        ->assertSessionHasErrors('email');

    expect($user->refresh()->email)->toBe('dewi@example.test');
});

test('leaving the password fields blank keeps the current password', function () {
    $user = User::factory()->create(['password' => 'old-password']);
    $passwordHash = $user->password;

    $this->actingAs($user)
        ->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
        ])
        ->assertRedirect('/profile');

    expect($user->refresh()->password)->toBe($passwordHash);
});

test('a visitor can change their password with the correct current password', function () {
    $user = User::factory()->create(['password' => 'old-password']);

    $this->actingAs($user)
        ->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertRedirect('/profile');

    expect(Hash::check('new-password', $user->refresh()->password))->toBeTrue();
});

test('a visitor cannot change their password with an incorrect current password', function () {
    $user = User::factory()->create(['password' => 'old-password']);
    $passwordHash = $user->password;

    $this->actingAs($user)
        ->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'current_password' => 'wrong-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertSessionHasErrors('current_password');

    expect($user->refresh()->password)->toBe($passwordHash);
});

test('a visitor must confirm a new password', function () {
    $user = User::factory()->create(['password' => 'old-password']);

    $this->actingAs($user)
        ->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'different-password',
        ])
        ->assertSessionHasErrors('password');
});
