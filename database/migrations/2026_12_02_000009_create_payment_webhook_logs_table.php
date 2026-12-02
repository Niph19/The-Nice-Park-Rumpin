<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_webhook_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('payment_id')->nullable()->constrained();
            $table->string('midtrans_order_id');
            $table->string('midtrans_transaction_id')->nullable();
            $table->string('transaction_status', 50)->nullable();
            $table->json('payload');
            $table->boolean('signature_valid');
            $table->timestamp('received_at')->useCurrent();
            $table->unique(
                ['midtrans_transaction_id', 'transaction_status'],
                'payment_webhook_logs_tx_status_unique',
            );
            $table->index('midtrans_order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_webhook_logs');
    }
};
