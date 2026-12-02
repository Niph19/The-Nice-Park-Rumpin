<?php

namespace App\Http\Controllers;

use App\Models\DailyQuota;
use App\Models\Holiday;
use App\Models\Product;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitCalendarController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
        ]);

        $product = isset($validated['product_id'])
            ? Product::query()->whereKey($validated['product_id'])->whereIn('category', ['tiket_umum', 'paket_rombongan'])->where('is_active', true)->firstOrFail()
            : null;

        $month = CarbonImmutable::parse(($validated['month'] ?? today()->format('Y-m')).'-01');
        $monthStart = $month->startOfMonth();
        $monthEnd = $month->endOfMonth();

        $quotas = DailyQuota::query()
            ->whereBetween('visit_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->get()
            ->keyBy(fn (DailyQuota $quota): string => $quota->visit_date->format('Y-m-d'));

        $holidays = Holiday::query()
            ->whereBetween('holiday_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->get()
            ->keyBy(fn (Holiday $holiday): string => $holiday->holiday_date->format('Y-m-d'));

        $today = CarbonImmutable::today();
        $days = collect(range(1, $month->daysInMonth))->map(function (int $day) use ($month, $today, $quotas, $holidays): array {
            $date = $month->setDay($day);
            $key = $date->format('Y-m-d');
            $quota = $quotas->get($key);
            $holiday = $holidays->get($key);
            $status = match (true) {
                $date->isBefore($today) => 'past',
                $quota === null => 'unconfigured',
                $quota->is_closed => 'closed',
                $quota->booked >= $quota->quota => 'full',
                default => 'available',
            };

            return [
                'date' => $date,
                'status' => $status,
                'remaining' => $status === 'available' ? $quota->quota - $quota->booked : null,
                'holiday' => $holiday?->name,
            ];
        });

        $requestedDate = $validated['date'] ?? null;
        $selectedDate = $requestedDate && $month->format('Y-m') === substr($requestedDate, 0, 7)
            ? $days->first(fn (array $day): bool => $day['date']->format('Y-m-d') === $requestedDate && $day['status'] === 'available')
            : null;

        $slots = array_merge(array_fill(0, $monthStart->dayOfWeekIso - 1, null), $days->all());
        $slots = array_pad($slots, (int) (ceil(count($slots) / 7) * 7), null);

        return view('calendar.index', [
            'month' => $monthStart,
            'weeks' => array_chunk($slots, 7),
            'selectedDate' => $selectedDate['date'] ?? null,
            'selectedRemaining' => $selectedDate['remaining'] ?? null,
            'previousMonth' => $monthStart->subMonth()->format('Y-m'),
            'nextMonth' => $monthStart->addMonth()->format('Y-m'),
            'product' => $product,
        ]);
    }
}
