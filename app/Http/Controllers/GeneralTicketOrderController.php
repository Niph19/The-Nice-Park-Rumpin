<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGeneralTicketOrderRequest;
use App\Models\DailyQuota;
use App\Models\Order;
use App\Models\Product;
use App\Services\DailyQuotaService;
use App\Services\GeneralTicketPriceCalculator;
use App\Services\VisitorCancellationService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GeneralTicketOrderController extends Controller
{
    private const DAILY_ACCOUNT_LIMIT = 10;

    public function index(Request $request): View
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->getKey())
            ->with(['product', 'dailyQuota', 'latestPayment'])
            ->latest()
            ->paginate(10);

        return view('orders.index', ['orders' => $orders]);
    }

    public function create(Request $request, GeneralTicketPriceCalculator $prices): View
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'visit_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        $product = Product::query()
            ->whereKey($validated['product_id'])
            ->whereIn('category', ['tiket_umum', 'paket_rombongan'])
            ->where('is_active', true)
            ->firstOrFail();

        $quota = DailyQuota::query()
            ->whereDate('visit_date', $validated['visit_date'])
            ->where('is_closed', false)
            ->first();

        abort_unless($quota && $quota->booked < $quota->quota, 404);
        $minimum = $product->min_quantity ?? 1;
        $accountRemaining = $product->category === 'tiket_umum'
            ? max(0, self::DAILY_ACCOUNT_LIMIT - $this->activeQuantityFor($request->user()->id, $validated['visit_date']))
            : null;
        $maximum = min($quota->quota - $quota->booked, $accountRemaining ?? PHP_INT_MAX);

        return view('orders.create', [
            'product' => $product,
            'visitDate' => $validated['visit_date'],
            'unitPrice' => $prices->unitPrice($product, $validated['visit_date']),
            'remaining' => $quota->quota - $quota->booked,
            'accountRemaining' => $accountRemaining,
            'minimum' => $minimum,
            'maximum' => $maximum,
            'isGroupPackage' => $product->category === 'paket_rombongan',
        ]);
    }

    public function store(
        StoreGeneralTicketOrderRequest $request,
        DailyQuotaService $quotas,
        GeneralTicketPriceCalculator $prices,
    ): RedirectResponse {
        $validated = $request->validated();
        $date = CarbonImmutable::createFromFormat('!Y-m-d', $validated['visit_date']);

        $order = DB::transaction(function () use ($request, $validated, $quotas, $prices, $date): Order {
            $product = Product::query()->sharedLock()->find($validated['product_id']);

            if (! $product || ! $product->is_active || ! in_array($product->category, ['tiket_umum', 'paket_rombongan'], true)) {
                throw ValidationException::withMessages(['product_id' => 'Produk tidak tersedia.']);
            }

            $quantity = (int) $validated['quantity'];
            $minimum = $product->min_quantity ?? 1;

            if ($quantity < $minimum) {
                throw ValidationException::withMessages(['quantity' => "Jumlah minimum tiket adalah {$minimum}."]);
            }

            $quota = $quotas->reserve($date->toDateString(), $quantity);
            if ($product->category === 'tiket_umum') {
                $existingQuantity = $this->activeQuantityFor($request->user()->id, $date->toDateString());

                if ($existingQuantity + $quantity > self::DAILY_ACCOUNT_LIMIT) {
                    throw ValidationException::withMessages(['quantity' => 'Batas tiket per akun adalah 10 tiket per hari.']);
                }
            }

            $unitPrice = $prices->unitPrice($product, $date->toDateString());

            $order = Order::query()->create([
                'booking_code' => 'TNP-'.Str::upper((string) Str::ulid()),
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'daily_quota_id' => $quota->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_amount' => $prices->total($unitPrice, $quantity),
                'status' => 'menunggu_pembayaran',
            ]);

            $order->statusLogs()->create(['status' => $order->status]);

            return $order;
        });

        return redirect()->route('orders.show', $order);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless((int) $order->user_id === (int) $request->user()->id, 404);

        return view('orders.show', [
            'order' => $order->load([
                'product',
                'dailyQuota',
                'schoolRequest',
                'latestPayment',
                'statusLogs' => fn ($query) => $query->oldest('created_at'),
                'eTicket',
            ]),
            'canContinueToPayment' => $order->school_request_id === null
                || $order->schoolRequest?->status === 'disetujui',
        ]);
    }

    public function cancel(Request $request, Order $order, VisitorCancellationService $cancellations): RedirectResponse
    {
        $cancellations->cancelOrder($order, (int) $request->user()->id);

        return redirect()->route('orders.show', $order)->with('status', 'Pesanan berhasil dibatalkan.');
    }

    private function activeQuantityFor(int $userId, string $visitDate): int
    {
        return (int) Order::query()
            ->where('user_id', $userId)
            ->whereIn('status', ['menunggu_pembayaran', 'dibayar', 'selesai'])
            ->whereHas('product', fn ($query) => $query->where('category', 'tiket_umum'))
            ->whereHas('dailyQuota', fn ($query) => $query->whereDate('visit_date', $visitDate))
            ->sum('quantity');
    }
}
