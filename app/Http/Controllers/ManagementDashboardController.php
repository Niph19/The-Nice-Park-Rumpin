<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\SchoolRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagementDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->role !== 'admin') {
            return view('management.dashboard', [
                'user' => $user,
                'adminMetrics' => null,
            ]);
        }

        $pendingRequestStatuses = ['diajukan', 'ditinjau', 'perlu_revisi'];
        $paidOrderStatuses = ['dibayar', 'selesai'];

        $orderCountsByStatus = Order::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $totalOrders = (int) $orderCountsByStatus->sum();
        $paidOrdersCount = (int) ($orderCountsByStatus->get('dibayar', 0) + $orderCountsByStatus->get('selesai', 0));
        $pendingPaymentOrdersCount = (int) $orderCountsByStatus->get('menunggu_pembayaran', 0);
        $closedOrdersCount = (int) ($orderCountsByStatus->get('dibatalkan', 0) + $orderCountsByStatus->get('kedaluwarsa', 0));

        $verifiedRevenue = (float) Order::query()
            ->whereIn('status', $paidOrderStatuses)
            ->sum('total_amount');

        $pendingSchoolRequestsCount = SchoolRequest::query()
            ->whereIn('status', $pendingRequestStatuses)
            ->count();

        $problemPaymentsQuery = Payment::query()
            ->where(function ($query): void {
                $query->whereIn('status', ['gagal', 'kedaluwarsa'])
                    ->orWhere(function ($lateQuery): void {
                        $lateQuery->where('status', 'berhasil')
                            ->whereHas('order', function ($orderQuery): void {
                                $orderQuery->whereIn('status', ['kedaluwarsa', 'dibatalkan']);
                            });
                    });
            });

        $problemPaymentsCount = (clone $problemPaymentsQuery)->count();

        $recentOrders = Order::query()
            ->with(['user', 'product', 'dailyQuota', 'latestPayment'])
            ->latest()
            ->limit(5)
            ->get();

        $recentPendingRequests = SchoolRequest::query()
            ->with(['user', 'product'])
            ->whereIn('status', $pendingRequestStatuses)
            ->latest()
            ->limit(5)
            ->get();

        $recentProblemPayments = $problemPaymentsQuery
            ->with(['order.user', 'order.product'])
            ->latest()
            ->limit(5)
            ->get();

        return view('management.dashboard', [
            'user' => $user,
            'adminMetrics' => [
                'totalOrders' => $totalOrders,
                'paidOrdersCount' => $paidOrdersCount,
                'pendingPaymentOrdersCount' => $pendingPaymentOrdersCount,
                'closedOrdersCount' => $closedOrdersCount,
                'verifiedRevenue' => $verifiedRevenue,
                'pendingSchoolRequestsCount' => $pendingSchoolRequestsCount,
                'problemPaymentsCount' => $problemPaymentsCount,
                'recentOrders' => $recentOrders,
                'recentPendingRequests' => $recentPendingRequests,
                'recentProblemPayments' => $recentProblemPayments,
            ],
        ]);
    }
}
