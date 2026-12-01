<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

dataset('non-admin roles', ['petugas', 'pengunjung']);

test('only admins can view the staff account list', function () {
    User::factory()->create([
        'name' => 'Petugas Contoh',
        'email' => 'petugas@example.test',
        'role' => 'petugas',
        'is_active' => true,
    ]);
    User::factory()->create([
        'name' => 'Petugas Nonaktif',
        'email' => 'nonaktif@example.test',
        'role' => 'petugas',
        'is_active' => false,
    ]);
    User::factory()->create(['email' => 'visitor@example.test', 'role' => 'pengunjung']);
    User::factory()->create(['email' => 'another-admin@example.test', 'role' => 'admin']);

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get('/management/staff')
        ->assertSuccessful()
        ->assertSee('Petugas Contoh')
        ->assertSee('Aktif')
        ->assertSee('Petugas Nonaktif')
        ->assertSee('Nonaktif')
        ->assertSee('Nonaktifkan')
        ->assertDontSee('visitor@example.test')
        ->assertDontSee('another-admin@example.test');
});

test('a guest is redirected to management login from staff accounts', function () {
    $this->get('/management/staff')->assertRedirect('/management/login');
});

test('petugas and visitors are forbidden from staff account management', function (string $role) {
    $this->actingAs(User::factory()->create(['role' => $role]))
        ->get('/management/staff')
        ->assertForbidden();
})->with('non-admin roles');

test('an admin can create a staff account with a fixed staff role and hashed password', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->post('/management/staff', [
            'name' => 'Petugas Baru',
            'email' => 'baru@example.test',
            'phone' => '081234567890',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'role' => 'admin',
        ])
        ->assertRedirect();

    $staff = User::where('email', 'baru@example.test')->firstOrFail();

    expect($staff->name)->toBe('Petugas Baru')
        ->and($staff->phone)->toBe('081234567890')
        ->and($staff->role)->toBe('petugas')
        ->and($staff->is_active)->toBeTrue()
        ->and(Hash::check('secure-password', $staff->password))->toBeTrue();
});

test('staff account creation validates required fields', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->from('/management/staff')
        ->post('/management/staff', [])
        ->assertSessionHasErrors(['name', 'email', 'phone', 'password']);
});

test('staff account creation requires a unique email', function () {
    User::factory()->create(['email' => 'used@example.test', 'role' => 'pengunjung']);

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->from('/management/staff/create')
        ->post('/management/staff', [
            'name' => 'Petugas Baru',
            'email' => 'used@example.test',
            'phone' => '081234567890',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ])
        ->assertSessionHasErrors('email');
});

test('an admin can update a staff account without changing its role', function () {
    $staff = User::factory()->create([
        'name' => 'Nama Lama',
        'email' => 'staff@example.test',
        'phone' => '081111111111',
        'role' => 'petugas',
    ]);

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->put('/management/staff/'.$staff->id, [
            'name' => 'Nama Baru',
            'email' => 'staff-baru@example.test',
            'phone' => '082222222222',
            'role' => 'admin',
        ])
        ->assertRedirect();

    expect($staff->refresh()->only(['name', 'email', 'phone', 'role']))
        ->toBe([
            'name' => 'Nama Baru',
            'email' => 'staff-baru@example.test',
            'phone' => '082222222222',
            'role' => 'petugas',
        ]);
});

test('an admin can deactivate a staff account', function () {
    $staff = User::factory()->create([
        'email' => 'staff@example.test',
        'role' => 'petugas',
        'is_active' => true,
    ]);

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->patch('/management/staff/'.$staff->id, ['is_active' => false])
        ->assertRedirect();

    expect($staff->refresh()->is_active)->toBeFalse();
});

dataset('non-admin deactivation roles', ['petugas', 'pengunjung']);

test('non-admin users cannot deactivate a staff account', function (string $role) {
    $staff = User::factory()->create(['role' => 'petugas', 'is_active' => true]);

    $this->actingAs(User::factory()->create(['role' => $role]))
        ->patch('/management/staff/'.$staff->id, ['is_active' => false])
        ->assertForbidden();

    expect($staff->refresh()->is_active)->toBeTrue();
})->with('non-admin deactivation roles');

dataset('protected user roles', ['pengunjung', 'admin']);

test('an admin cannot edit or deactivate a non-staff account through staff management', function (string $role) {
    $target = User::factory()->create([
        'name' => 'Akun Dilindungi',
        'email' => $role.'@example.test',
        'role' => $role,
        'is_active' => true,
    ]);

    $response = $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->put('/management/staff/'.$target->id, [
            'name' => 'Tidak Boleh Berubah',
            'email' => 'changed@example.test',
            'phone' => '089999999999',
            'is_active' => false,
        ]);

    expect($response->status())->toBeIn([403, 404]);
    expect($target->refresh()->only(['name', 'email', 'role', 'is_active']))
        ->toBe([
            'name' => 'Akun Dilindungi',
            'email' => $role.'@example.test',
            'role' => $role,
            'is_active' => true,
        ]);
})->with('protected user roles');

test('inactive staff cannot log in to management', function () {
    $staff = User::factory()->create([
        'email' => 'inactive@example.test',
        'password' => 'staff-password',
        'role' => 'petugas',
        'is_active' => false,
    ]);

    $this->from('/management/login')->post('/management/login', [
        'email' => $staff->email,
        'password' => 'staff-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('an inactive staff session cannot access management', function () {
    $staff = User::factory()->create([
        'role' => 'petugas',
        'is_active' => false,
    ]);

    $this->actingAs($staff)
        ->get('/management')
        ->assertForbidden();
});
