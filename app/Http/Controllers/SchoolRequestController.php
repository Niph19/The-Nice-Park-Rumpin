<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSchoolRequestRequest;
use App\Models\Product;
use App\Models\SchoolRequest;
use App\Services\VisitorCancellationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SchoolRequestController extends Controller
{
    public function create(Request $request): View
    {
        $products = Product::query()
            ->where('category', 'paket_sekolah')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        abort_if($products->isEmpty(), 404);
        $validated = $request->validate(['product_id' => ['nullable', 'integer']]);
        $selectedProductId = $validated['product_id'] ?? null;

        if ($selectedProductId !== null) {
            abort_unless($products->contains('id', (int) $selectedProductId), 404);
        }

        return view('school-requests.create', compact('products', 'selectedProductId'));
    }

    public function edit(Request $request, SchoolRequest $schoolRequest): View
    {
        abort_unless((int) $schoolRequest->user_id === (int) $request->user()->id, 404);
        abort_unless($schoolRequest->status === 'perlu_revisi', 404);

        $products = Product::query()
            ->where('category', 'paket_sekolah')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('school-requests.create', [
            'products' => $products,
            'selectedProductId' => $schoolRequest->product_id,
            'schoolRequest' => $schoolRequest,
            'revisionNote' => $schoolRequest->logs()->where('status', 'perlu_revisi')->latest('id')->value('note'),
        ]);
    }

    public function index(Request $request): View
    {
        return view('school-requests.index', [
            'schoolRequests' => SchoolRequest::query()
                ->where('user_id', $request->user()->getKey())
                ->with(['product', 'order.latestPayment', 'logs' => fn ($query) => $query->oldest('created_at')])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function store(StoreSchoolRequestRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated): void {
            $product = Product::query()->whereKey($validated['product_id'])->sharedLock()->first();

            abort_unless($product && $product->is_active && $product->category === 'paket_sekolah', 404);
            $minimum = (int) ($product->min_quantity ?? 1);

            if ((int) $validated['participant_count'] < $minimum) {
                throw ValidationException::withMessages([
                    'participant_count' => "Jumlah minimum peserta paket sekolah adalah {$minimum}.",
                ]);
            }

            $schoolRequest = SchoolRequest::query()->create([
                'user_id' => $request->user()->getKey(),
                'product_id' => $product->getKey(),
                'school_name' => $validated['school_name'],
                'pic_name' => $validated['pic_name'],
                'contact_phone' => $validated['contact_phone'],
                'visit_date' => $validated['visit_date'],
                'participant_count' => $validated['participant_count'],
                'status' => 'diajukan',
            ]);
            $schoolRequest->logs()->create([
                'changed_by' => $request->user()->getKey(),
                'status' => $schoolRequest->status,
                'note' => 'Permintaan paket sekolah diajukan.',
                'created_at' => now(),
            ]);
        });

        return redirect()->route('school-requests.index')->with('status', 'Permintaan paket sekolah berhasil dikirim.');
    }

    public function update(StoreSchoolRequestRequest $request, SchoolRequest $schoolRequest): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $schoolRequest, $validated): void {
            $schoolRequest = SchoolRequest::query()->whereKey($schoolRequest->getKey())->lockForUpdate()->firstOrFail();
            abort_unless(
                (int) $schoolRequest->user_id === (int) $request->user()->id
                    && $schoolRequest->status === 'perlu_revisi',
                409,
            );

            $product = Product::query()->whereKey($validated['product_id'])->sharedLock()->first();
            abort_unless($product && $product->is_active && $product->category === 'paket_sekolah', 404);

            if ((int) $validated['participant_count'] < (int) ($product->min_quantity ?? 1)) {
                throw ValidationException::withMessages([
                    'participant_count' => 'Jumlah peserta berada di bawah batas minimum paket sekolah.',
                ]);
            }

            $schoolRequest->update([
                'product_id' => $product->getKey(),
                'school_name' => $validated['school_name'],
                'pic_name' => $validated['pic_name'],
                'contact_phone' => $validated['contact_phone'],
                'visit_date' => $validated['visit_date'],
                'participant_count' => $validated['participant_count'],
                'status' => 'diajukan',
            ]);
            $schoolRequest->logs()->create([
                'changed_by' => $request->user()->getKey(),
                'status' => 'diajukan',
                'note' => 'Permintaan diperbarui dan dikirim ulang oleh pemohon.',
                'created_at' => now(),
            ]);
        });

        return redirect()->route('school-requests.index')->with('status', 'Permintaan berhasil diperbarui dan dikirim ulang.');
    }

    public function cancel(Request $request, SchoolRequest $schoolRequest, VisitorCancellationService $cancellations): RedirectResponse
    {
        $cancellations->cancelSchoolRequest($schoolRequest, (int) $request->user()->getKey());

        return redirect()->route('school-requests.index')->with('status', 'Permintaan berhasil dibatalkan.');
    }
}
