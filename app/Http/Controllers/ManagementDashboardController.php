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
        $pendingRequestStatuses = ['diajukan', 'ditinjau', 'perlu_revisi'];

        if ($user->role !== 'admin') {
            $todayStart = now()->startOfDay();
            $todayEnd = now()->endOfDay();

            $todaysOrdersQuery = Order::query()
                ->whereBetween('created_at', [$todayStart, $todayEnd]);

            $todaysOrdersCount = (clone $todaysOrdersQuery)->count();
            $todaysOrders = $todaysOrdersQuery
                ->with(['user', 'product', 'dailyQuota', 'latestPayment'])
                ->latest()
                ->limit(5)
                ->get();

            $pendingSchoolRequestsQuery = SchoolRequest::query()
                ->whereIn('status', $pendingRequestStatuses);

            $pendingSchoolRequestsCount = (clone $pendingSchoolRequestsQuery)->count();
            $recentPendingRequests = $pendingSchoolRequestsQuery
                ->with(['user', 'product'])
                ->latest()
                ->limit(5)
                ->get();

            $pendingPaymentsQuery = Payment::query()
                ->where('status', 'pending');

            $pendingPaymentsCount = (clone $pendingPaymentsQuery)->count();
            $recentPendingPayments = $pendingPaymentsQuery
                ->with(['order.user', 'order.product'])
                ->latest()
                ->limit(5)
                ->get();

            return view('management.dashboard', [
                'user' => $user,
                'adminMetrics' => null,
                'petugasMetrics' => [
                    'todaysOrdersCount' => $todaysOrdersCount,
                    'pendingSchoolRequestsCount' => $pendingSchoolRequestsCount,
                    'pendingPaymentsCount' => $pendingPaymentsCount,
                    'todaysOrders' => $todaysOrders,
                    'recentPendingRequests' => $recentPendingRequests,
                    'recentPendingPayments' => $recentPendingPayments,
                ],
            ]);
        }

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
            'petugasMetrics' => null,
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
