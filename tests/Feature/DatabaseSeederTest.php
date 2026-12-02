<?php

use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use LogicException;

uses(RefreshDatabase::class);

test('database seeder creates demo accounts and products without duplicates', function () {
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
});

test('database seeder refuses to create demo credentials outside local and testing', function () {
    $this->app['env'] = 'production';

    expect(fn () => (new DatabaseSeeder)->run())
        ->toThrow(LogicException::class, 'Demo data can only be seeded in local or testing environments.');
});
