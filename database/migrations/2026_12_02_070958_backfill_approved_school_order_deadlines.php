<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $approvalTimes = DB::table('school_request_logs')
            ->select('school_request_id')
            ->selectRaw('MAX(created_at) as approved_at')
            ->where('status', 'disetujui')
            ->groupBy('school_request_id');

        DB::table('orders as school_orders')
            ->joinSub($approvalTimes, 'school_approvals', 'school_approvals.school_request_id', '=', 'school_orders.school_request_id')
            ->whereNotNull('school_orders.school_request_id')
            ->whereNull('school_orders.expires_at')
            ->select(['school_orders.id', 'school_approvals.approved_at'])
            ->orderBy('school_orders.id')
            ->get()
            ->each(function (object $order): void {
                DB::table('orders')
                    ->where('id', $order->id)
                    ->whereNull('expires_at')
                    ->update(['expires_at' => Carbon::parse($order->approved_at)->addHours(24)]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Existing order deadlines are retained when rolling back this data backfill.
    }
};
