<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ManagementOrderController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'visit_date' => ['nullable', 'date_format:Y-m-d'],
            'category' => ['nullable', Rule::in(['tiket_umum', 'paket_rombongan', 'paket_sekolah'])],
            'status' => ['nullable', Rule::in(['menunggu_pembayaran', 'dibayar', 'selesai', 'dibatalkan', 'kedaluwarsa'])],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $visitDate = $validated['visit_date'] ?? null;
        $category = $validated['category'] ?? null;
        $status = $validated['status'] ?? null;
        $search = isset($validated['search']) ? trim($validated['search']) : null;

        $orders = Order::query()
            ->with(['user', 'product', 'dailyQuota', 'latestPayment', 'schoolRequest'])
            ->when($visitDate, function ($query, string $date): void {
                $query->whereHas('dailyQuota', function ($quotaQuery) use ($date): void {
                    $quotaQuery->whereDate('visit_date', $date);
                });
            })
            ->when($category, function ($query, string $selectedCategory): void {
                $query->whereHas('product', function ($productQuery) use ($selectedCategory): void {
                    $productQuery->where('category', $selectedCategory);
                });
            })
            ->when($status, function ($query, string $selectedStatus): void {
                $query->where('status', $selectedStatus);
            })
            ->when($search !== null && $search !== '', function ($query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function ($searchQuery) use ($like): void {
                    $searchQuery->where('booking_code', 'like', $like)
                        ->orWhereHas('user', function ($userQuery) use ($like): void {
                            $userQuery->where('name', 'like', $like)
                                ->orWhere('email', 'like', $like);
                        })
                        ->orWhereHas('schoolRequest', function ($schoolQuery) use ($like): void {
                            $schoolQuery->where('school_name', 'like', $like);
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('management.orders.index', [
            'user' => $request->user(),
            'orders' => $orders,
            'filters' => [
                'visit_date' => $visitDate,
                'category' => $category,
                'status' => $status,
                'search' => $search,
            ],
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        $order->load([
            'user',
            'product',
            'dailyQuota',
            'schoolRequest',
            'payments' => fn ($query) => $query->with('verifiedBy')->latest(),
            'eTicket',
            'statusLogs' => fn ($query) => $query->orderBy('created_at')->orderBy('id'),
        ]);

        return view('management.orders.show', [
            'user' => $request->user(),
            'order' => $order,
        ]);
    }
}
