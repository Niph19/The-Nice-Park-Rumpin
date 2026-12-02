<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('catalog lists active products with prices and package minimums but hides inactive products', function () {
    DB::table('products')->insert([
        ['category' => 'tiket_umum', 'name' => 'Tiket Umum', 'description' => 'Tiket masuk.', 'terms_and_conditions' => null, 'price_weekday' => 30000, 'price_holiday' => 35000, 'min_quantity' => null, 'is_active' => true],
        ['category' => 'paket_rombongan', 'name' => 'Paket Rombongan', 'description' => 'Untuk rombongan.', 'terms_and_conditions' => 'Pesan lebih awal.', 'price_weekday' => 25000, 'price_holiday' => 30000, 'min_quantity' => 10, 'is_active' => true],
        ['category' => 'paket_sekolah', 'name' => 'Paket Sekolah', 'description' => 'Untuk sekolah.', 'terms_and_conditions' => null, 'price_weekday' => 20000, 'price_holiday' => 25000, 'min_quantity' => 30, 'is_active' => true],
        ['category' => 'tiket_umum', 'name' => 'Tiket Nonaktif', 'description' => 'Tidak ditampilkan.', 'terms_and_conditions' => null, 'price_weekday' => 1, 'price_holiday' => 1, 'min_quantity' => null, 'is_active' => false],
    ]);

    $this->get('/catalog')
        ->assertSuccessful()
        ->assertSee('Tiket Umum')
        ->assertSee('Paket Rombongan')
        ->assertSee('Paket Sekolah')
        ->assertSee('Rp30.000')
        ->assertSee('Rp35.000')
        ->assertSee('Pesan lebih awal.')
        ->assertSee('10')
        ->assertSee('30')
        ->assertDontSee('Tiket Nonaktif');
});

test('catalog shows an empty state when there are no active products', function () {
    $this->get('/catalog')->assertSuccessful()->assertSee('Belum ada tiket atau paket aktif untuk ditampilkan.');
});

test('product detail shows its description price minimum and terms', function () {
    $id = DB::table('products')->insertGetId([
        'category' => 'paket_sekolah', 'name' => 'Paket Sekolah', 'description' => 'Untuk institusi pendidikan.',
        'terms_and_conditions' => 'Ajukan permintaan terlebih dahulu.', 'price_weekday' => 20000,
        'price_holiday' => 25000, 'min_quantity' => 30, 'is_active' => true,
    ]);

    $this->get('/catalog/'.$id)
        ->assertSuccessful()
        ->assertSee('Paket Sekolah')
        ->assertSee('Untuk institusi pendidikan.')
        ->assertSee('Rp20.000')
        ->assertSee('Rp25.000')
        ->assertSee('30')
        ->assertSee('Ajukan permintaan terlebih dahulu.');
});

test('product detail hides inactive products', function () {
    $id = DB::table('products')->insertGetId([
        'category' => 'tiket_umum', 'name' => 'Tiket Nonaktif', 'description' => 'Tidak tersedia.',
        'terms_and_conditions' => null, 'price_weekday' => 30000, 'price_holiday' => 35000,
        'min_quantity' => null, 'is_active' => false,
    ]);

    $this->get('/catalog/'.$id)->assertNotFound();
});

test('catalog and product detail include bilingual English attributes for product name, description, and terms', function () {
    $id = DB::table('products')->insertGetId([
        'category' => 'paket_rombongan',
        'name' => 'Paket Rombongan',
        'description' => 'Paket untuk rombongan umum. Akses seluruh fasilitas mengikuti kebijakan tiket masuk umum.',
        'terms_and_conditions' => 'Pesan lebih awal.',
        'price_weekday' => 25000,
        'price_holiday' => 30000,
        'min_quantity' => 10,
        'is_active' => true,
    ]);

    $this->get('/catalog')
        ->assertSuccessful()
        ->assertSee('data-en="Group Package"', false)
        ->assertSee('data-en="Package for general groups. Access to all facilities follows the general admission policy."', false)
        ->assertSee('data-en="Book in advance."', false);

    $this->get('/catalog/'.$id)
        ->assertSuccessful()
        ->assertSee('data-en="Group Package"', false)
        ->assertSee('data-en="Package for general groups. Access to all facilities follows the general admission policy."', false)
        ->assertSee('data-en="Book in advance."', false);
});
