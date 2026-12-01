<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained();
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->string('midtrans_order_id')->unique();
            $table->string('snap_token');
            $table->string('payment_method')->nullable();
            $table->decimal('gross_amount', 12, 2);
            $table->enum('status', ['pending', 'berhasil', 'gagal', 'kedaluwarsa'])->default('pending');
            $table->enum('verification_type', ['otomatis', 'manual'])->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
