<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->enum('category', ['tiket_umum', 'paket_rombongan', 'paket_sekolah']);
            $table->string('name');
            $table->text('description');
            $table->decimal('price_weekday', 12, 2);
            $table->decimal('price_holiday', 12, 2);
            $table->integer('min_quantity')->nullable();
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
