<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use LogicException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('Demo data can only be seeded in local or testing environments.');
        }

        foreach ([
            [
                'name' => 'Admin',
                'email' => 'test@example.com',
                'phone' => '081234567890',
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas',
                'email' => 'petugas@example.test',
                'phone' => '081234567891',
                'role' => 'petugas',
            ],
            [
                'name' => 'Pengunjung A',
                'email' => 'pengunjung@example.test',
                'phone' => '081234567892',
                'role' => 'pengunjung',
            ],
            [
                'name' => 'Pengunjung B',
                'email' => 'pengunjung2@example.test',
                'phone' => '081234567893',
                'role' => 'pengunjung',
            ],
        ] as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    ...$user,
                    'password' => 'password',
                    'is_active' => true,
                ],
            );
        }

        foreach ([
            [
                'category' => 'tiket_umum',
                'name' => 'Tiket Umum',
                'description' => 'Tiket masuk taman untuk data demonstrasi.',
                'price_weekday' => 30000,
                'price_holiday' => 35000,
                'min_quantity' => null,
            ],
            [
                'category' => 'paket_rombongan',
                'name' => 'Paket Rombongan',
                'description' => 'Paket untuk rombongan umum. Akses seluruh fasilitas mengikuti kebijakan tiket masuk umum.',
                'price_weekday' => 25000,
                'price_holiday' => 30000,
                'min_quantity' => 10,
            ],
            [
                'category' => 'paket_sekolah',
                'name' => 'Paket Sekolah',
                'description' => 'Paket untuk sekolah dan institusi pendidikan. Akses seluruh fasilitas mengikuti kebijakan tiket masuk umum.',
                'price_weekday' => 20000,
                'price_holiday' => 25000,
                'min_quantity' => 30,
            ],
        ] as $product) {
            Product::firstOrCreate(
                [
                    'category' => $product['category'],
                    'name' => $product['name'],
                ],
                [
                    ...$product,
                    'is_active' => true,
                ],
            );
        }

        $this->call(DemoParkDataSeeder::class);
    }
}
