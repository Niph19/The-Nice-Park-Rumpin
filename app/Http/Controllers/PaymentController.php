<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\MidtransNotificationService;
use App\Services\MidtransSnapService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PaymentController extends Controller
{
    public function store(Request $request, Order $order, MidtransSnapService $snap): RedirectResponse
    {
        abort_unless((int) $order->user_id === (int) $request->user()->id, 404);

        if (blank(config('services.midtrans.server_key')) || blank(config('services.midtrans.client_key'))) {
            throw ValidationException::withMessages([
                'payment' => 'Pembayaran belum dikonfigurasi. Silakan coba lagi nanti.',
            ]);
        }

        $payment = DB::transaction(function () use ($request, $order, $snap): Payment {
            $order = Order::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();

            abort_unless((int) $order->user_id === (int) $request->user()->id, 404);
            abort_unless($order->status === 'menunggu_pembayaran', 409);
            abort_if($order->expires_at?->isPast(), 409);

            $existingPayment = $order->payments()->where('status', 'pending')->latest('id')->first();

            if ($existingPayment) {
                return $existingPayment;
            }

            $amount = (float) $order->total_amount;

            if ($amount <= 0 || $amount !== floor($amount)) {
                throw ValidationException::withMessages([
                    'payment' => 'Total pesanan tidak dapat diproses oleh metode pembayaran ini.',
                ]);
            }

            $midtransOrderId = 'TNP-PAY-'.Str::upper((string) Str::ulid());
            $pageExpiresAt = now()->addHours(24);

            try {
                $transaction = $snap->createTransaction([
                    'transaction_details' => [
                        'order_id' => $midtransOrderId,
                        'gross_amount' => (int) $amount,
                    ],
                    'page_expiry' => [
                        'duration' => 24,
                        'unit' => 'hours',
                    ],
                    'callbacks' => [
                        'finish' => route('orders.payments.finish', $order),
                    ],
                ]);
            } catch (Throwable $exception) {
                Log::warning('Midtrans Snap token creation failed.', [
                    'order_id' => $order->getKey(),
                    'exception_type' => $exception::class,
                ]);

                throw ValidationException::withMessages([
                    'payment' => 'Halaman pembayaran belum dapat dibuka. Silakan coba lagi.',
                ]);
            }

            if (blank($transaction->token ?? null)) {
                Log::warning('Midtrans Snap returned an empty token.', ['order_id' => $order->getKey()]);

                throw ValidationException::withMessages([
                    'payment' => 'Halaman pembayaran belum dapat dibuka. Silakan coba lagi.',
                ]);
            }

            $order->update(['expires_at' => $pageExpiresAt]);

            return $order->payments()->create([
                'midtrans_order_id' => $midtransOrderId,
                'snap_token' => $transaction->token,
                'gross_amount' => $amount,
                'status' => 'pending',
            ]);
        });

        return redirect()->route('payments.show', $payment);
    }

    public function finish(
        Request $request,
        Order $order,
        MidtransSnapService $snap,
        MidtransNotificationService $notifications,
    ): RedirectResponse {
        return $this->refreshOrderPaymentStatus($request, $order, $snap, $notifications);
    }

    public function refreshStatus(
        Request $request,
        Order $order,
        MidtransSnapService $snap,
        MidtransNotificationService $notifications,
    ): RedirectResponse {
        return $this->refreshOrderPaymentStatus($request, $order, $snap, $notifications);
    }

    public function show(Request $request, Payment $payment): View
    {
        $payment->load(['order.product', 'order.dailyQuota']);
        abort_unless((int) $payment->order->user_id === (int) $request->user()->id, 404);

        return view('payments.show', [
            'payment' => $payment,
            'clientKey' => config('services.midtrans.client_key'),
        ]);
    }

    private function refreshOrderPaymentStatus(
        Request $request,
        Order $order,
        MidtransSnapService $snap,
        MidtransNotificationService $notifications,
    ): RedirectResponse {
        abort_unless((int) $order->user_id === (int) $request->user()->id, 404);

        $payment = $order->payments()->latest('id')->first();

        if (! $payment) {
            return redirect()->route('orders.show', $order)
                ->with('payment_status_message', [
                    'id' => 'Belum ada pembayaran yang perlu diperiksa.',
                    'en' => 'There is no payment to check yet.',
                ]);
        }

        try {
            $verified = $snap->transactionStatus($payment->midtrans_order_id);
            $notifications->applyVerifiedStatus($payment, $verified);
        } catch (Throwable $exception) {
            Log::warning('Midtrans return status verification failed.', [
                'payment_id' => $payment->getKey(),
                'exception_type' => $exception::class,
                'exception_code' => $exception->getCode(),
            ]);
        }

        $payment->refresh();

        $message = match ($payment->status) {
            'berhasil' => [
                'id' => 'Pembayaran terverifikasi. E-ticket kamu tersedia di detail pesanan.',
                'en' => 'Payment verified. Your e-ticket is available in the order details.',
            ],
            'pending' => [
                'id' => 'Pembayaran belum terkonfirmasi. Jika baru membayar, tunggu sebentar lalu periksa lagi.',
                'en' => 'Payment is not confirmed yet. If you just paid, wait a moment and check again.',
            ],
            'gagal' => [
                'id' => 'Midtrans belum mengonfirmasi pembayaran berhasil. Periksa lagi atau lanjutkan pembayaran.',
                'en' => 'Midtrans has not confirmed a successful payment. Check again or continue payment.',
            ],
            'kedaluwarsa' => [
                'id' => 'Batas waktu pembayaran telah berakhir.',
                'en' => 'The payment deadline has passed.',
            ],
            default => [
                'id' => 'Status pembayaran belum dapat diverifikasi. Silakan coba lagi nanti.',
                'en' => 'The payment status could not be verified. Please try again later.',
            ],
        };

        return redirect()->route('orders.show', $order)->with('payment_status_message', $message);
    }
}
