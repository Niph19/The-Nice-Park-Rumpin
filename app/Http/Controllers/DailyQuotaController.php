<?php

namespace App\Http\Controllers;

use App\Models\DailyQuota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DailyQuotaController extends Controller
{
    public function index(): View
    {
        return view('management.quotas.index', [
            'quotas' => DailyQuota::query()->orderByDesc('visit_date')->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'visit_date' => ['required', 'date', Rule::unique('daily_quotas', 'visit_date')],
            'quota' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'is_closed' => ['nullable', 'boolean'],
            'close_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $isClosed = (bool) ($validated['is_closed'] ?? false);

        DailyQuota::query()->create([
            'visit_date' => $validated['visit_date'],
            'quota' => $validated['quota'],
            'is_closed' => $isClosed,
            'close_reason' => $isClosed ? ($validated['close_reason'] ?? null) : null,
        ]);

        return redirect()->route('management.quotas.index')->with('status', 'Kuota tanggal berhasil ditambahkan.');
    }

    public function update(Request $request, DailyQuota $quota): RedirectResponse
    {
        $validated = $request->validate([
            'visit_date' => ['required', 'date', Rule::in([$quota->visit_date->format('Y-m-d')])],
            'quota' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'is_closed' => ['required', 'boolean'],
            'close_reason' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($quota, $validated): void {
            $lockedQuota = DailyQuota::query()->lockForUpdate()->findOrFail($quota->getKey());

            if ((int) $validated['quota'] < $lockedQuota->booked) {
                throw ValidationException::withMessages([
                    'quota' => 'Kapasitas tidak boleh lebih kecil dari kuota yang sudah dipesan.',
                ]);
            }

            $lockedQuota->update([
                'quota' => $validated['quota'],
                'is_closed' => (bool) $validated['is_closed'],
                'close_reason' => (bool) $validated['is_closed'] ? ($validated['close_reason'] ?? null) : null,
            ]);
        });

        return redirect()->route('management.quotas.index')->with('status', 'Kuota tanggal berhasil diperbarui.');
    }
}
