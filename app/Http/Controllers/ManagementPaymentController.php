<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ManagementPaymentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['pending', 'berhasil', 'gagal', 'kedaluwarsa'])],
            'visit_date' => ['nullable', 'date_format:Y-m-d'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $payments = Payment::query()
            ->with(['order.user', 'order.product', 'order.dailyQuota', 'verifiedBy'])
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['visit_date'] ?? null, function ($query, string $date): void {
                $query->whereHas('order.dailyQuota', fn ($quotaQuery) => $quotaQuery->whereDate('visit_date', $date));
            })
            ->when(isset($filters['search']) && trim($filters['search']) !== '', function ($query) use ($filters): void {
                $search = '%'.trim($filters['search']).'%';
                $query->where(function ($paymentQuery) use ($search): void {
                    $paymentQuery->where('midtrans_order_id', 'like', $search)
                        ->orWhereHas('order', function ($orderQuery) use ($search): void {
                            $orderQuery->where('booking_code', 'like', $search)
                                ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', $search));
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('management.payments.index', [
            'user' => $request->user(),
            'payments' => $payments,
            'filters' => $filters,
        ]);
    }
}
