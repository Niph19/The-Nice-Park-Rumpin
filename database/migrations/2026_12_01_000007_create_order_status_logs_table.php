<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained();
            $table->enum('status', ['menunggu_pembayaran', 'dibayar', 'selesai', 'dibatalkan', 'kedaluwarsa']);
            $table->string('note', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        DB::table('orders')->orderBy('id')->chunkById(500, function ($orders): void {
            $loggedAt = now();

            DB::table('order_status_logs')->insert($orders->map(fn ($order) => [
                'order_id' => $order->id,
                'status' => $order->status,
                'note' => 'Status saat riwayat mulai diterapkan',
                'created_at' => $loggedAt,
            ])->all());
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_logs');
    }
};
