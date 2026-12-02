<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('e_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained();
            $table->foreignId('validated_by')->nullable()->constrained('users');
            $table->string('qr_token')->unique();
            $table->string('image_path')->nullable();
            $table->enum('status', ['belum_dipakai', 'dipakai']);
            $table->dateTime('issued_at');
            $table->dateTime('emailed_at')->nullable();
            $table->dateTime('used_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('e_tickets');
    }
};
