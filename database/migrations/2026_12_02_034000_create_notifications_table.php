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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('order_id')->nullable()->constrained();
            // school_requests is introduced in Sprint 4; attach its foreign key there.
            $table->unsignedBigInteger('school_request_id')->nullable();
            $table->string('type');
            $table->enum('status', ['antre', 'terkirim', 'gagal']);
            $table->dateTime('sent_at')->nullable();
            $table->index('school_request_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
