<?php

namespace App\Services;

use App\Models\DailyQuota;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class DailyQuotaService
{
    public function reserve(string $visitDate, int $quantity): DailyQuota
    {
        Validator::make([
            'visit_date' => $visitDate,
            'quantity' => $quantity,
        ], [
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'quantity' => ['required', 'integer', 'min:1'],
        ])->validate();

        return DB::transaction(function () use ($visitDate, $quantity): DailyQuota {
            $quota = DailyQuota::query()
                ->where('visit_date', $visitDate)
                ->lockForUpdate()
                ->first();

            if ($quota === null || $quota->is_closed) {
                throw ValidationException::withMessages([
                    'visit_date' => 'Tanggal kunjungan tidak tersedia.',
                ]);
            }

            $reserved = DailyQuota::query()
                ->whereKey($quota->getKey())
                ->where('is_closed', false)
                ->whereRaw('booked + ? <= quota', [$quantity])
                ->increment('booked', $quantity);

            if ($reserved !== 1) {
                throw ValidationException::withMessages([
                    'visit_date' => 'Kuota tanggal kunjungan tidak mencukupi.',
                ]);
            }

            return $quota->refresh();
        });
    }
}
