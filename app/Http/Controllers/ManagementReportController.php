<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ManagementReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'between:2020,2100'],
            'month' => ['nullable', 'integer', Rule::in(range(1, 12))],
        ]);
        $report = $this->reportData($filters);

        return view('management.reports.index', ['report' => $report, 'filters' => $filters]);
    }

    public function download(Request $request): Response
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'between:2020,2100'],
            'month' => ['nullable', 'integer', Rule::in(range(1, 12))],
        ]);
        $report = $this->reportData($filters);

        return Pdf::loadView('management.reports.pdf', ['report' => $report])
            ->setPaper('a4', 'portrait')
            ->download('laporan-pesanan-'.$report['periodKey'].'.pdf');
    }

    private function reportData(array $filters): array
    {
        $year = (int) ($filters['year'] ?? now()->year);
        $month = isset($filters['month']) ? (int) $filters['month'] : null;
        $start = now()->setDate($year, $month ?? 1, 1)->startOfDay();
        $end = $month === null ? $start->copy()->endOfYear() : $start->copy()->endOfMonth()->endOfDay();
        $orders = Order::query()->whereBetween('created_at', [$start, $end]);
        $byStatus = (clone $orders)->selectRaw('status, COUNT(*) as total_orders, SUM(total_amount) as total_amount')
            ->groupBy('status')->orderBy('status')->get();
        $byCategory = (clone $orders)->join('products', 'orders.product_id', '=', 'products.id')
            ->selectRaw('products.category, COUNT(*) as total_orders, SUM(orders.total_amount) as total_amount')
            ->groupBy('products.category')->orderBy('products.category')->get();
        $paidRevenue = Order::query()
            ->whereIn('status', ['dibayar', 'selesai'])
            ->whereHas('payments', fn ($query) => $query->whereBetween('paid_at', [$start, $end]))
            ->sum('total_amount');

        return [
            'year' => $year,
            'month' => $month,
            'periodLabel' => $month === null ? (string) $year : $start->format('F Y'),
            'periodKey' => $month === null ? (string) $year : $start->format('Y-m'),
            'orderCount' => (clone $orders)->count(),
            'paidRevenue' => (float) $paidRevenue,
            'byStatus' => $byStatus,
            'byCategory' => $byCategory,
        ];
    }
}
