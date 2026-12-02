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
        Schema::create('school_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('product_id')->constrained();
            $table->string('school_name');
            $table->string('pic_name');
            $table->string('contact_phone', 20);
            $table->date('visit_date');
            $table->unsignedInteger('participant_count');
            $table->enum('status', ['diajukan', 'ditinjau', 'perlu_revisi', 'disetujui', 'ditolak', 'dibatalkan', 'kedaluwarsa'])->default('diajukan');
            $table->timestamps();
            $table->index('status');
        });

        Schema::create('school_request_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('school_request_id')->constrained();
            $table->foreignId('changed_by')->constrained('users');
            $table->enum('status', ['diajukan', 'ditinjau', 'perlu_revisi', 'disetujui', 'ditolak', 'dibatalkan', 'kedaluwarsa']);
            $table->text('note')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_request_logs');
        Schema::dropIfExists('school_requests');
    }
};
