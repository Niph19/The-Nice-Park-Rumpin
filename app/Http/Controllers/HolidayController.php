<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HolidayController extends Controller
{
    public function index(): View
    {
        return view('management.holidays.index', [
            'holidays' => Holiday::query()->orderBy('holiday_date')->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Holiday::query()->create($request->validate([
            'holiday_date' => ['required', 'date', Rule::unique('holidays', 'holiday_date')],
            'name' => ['required', 'string', 'max:255'],
        ]));

        return redirect()->route('management.holidays.index')->with('status', 'Hari libur nasional berhasil ditambahkan.');
    }

    public function update(Request $request, Holiday $holiday): RedirectResponse
    {
        $holiday->update($request->validate([
            'holiday_date' => ['required', 'date', Rule::unique('holidays', 'holiday_date')->ignore($holiday)],
            'name' => ['required', 'string', 'max:255'],
        ]));

        return redirect()->route('management.holidays.index')->with('status', 'Hari libur nasional berhasil diperbarui.');
    }

    public function destroy(Holiday $holiday): RedirectResponse
    {
        $holiday->delete();

        return redirect()->route('management.holidays.index')->with('status', 'Hari libur nasional berhasil dihapus.');
    }
}
