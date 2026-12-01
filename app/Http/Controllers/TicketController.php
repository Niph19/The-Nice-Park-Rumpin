<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        return view('management.tickets.index', [
            'tickets' => Product::query()->where('category', 'tiket_umum')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('management.tickets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->ticketRules());

        Product::create([
            ...$validated,
            'category' => 'tiket_umum',
            'is_active' => true,
        ]);

        return redirect()->route('management.tickets.index')->with('status', 'Tiket berhasil dibuat.');
    }

    public function edit(Product $ticket): View
    {
        $this->ensureTicket($ticket);

        return view('management.tickets.edit', ['ticket' => $ticket]);
    }

    public function update(Request $request, Product $ticket): RedirectResponse
    {
        $this->ensureTicket($ticket);

        $ticket->update($request->validate([
            ...$this->ticketRules(),
            'is_active' => ['required', 'boolean'],
        ]));

        return redirect()->route('management.tickets.index')->with('status', 'Tiket berhasil diperbarui.');
    }

    public function destroy(Product $ticket): RedirectResponse
    {
        try {
            $deleted = DB::transaction(function () use ($ticket): bool {
                $ticket = Product::query()->lockForUpdate()->findOrFail($ticket->id);
                $this->ensureTicket($ticket);

                if ($this->isReferenced($ticket)) {
                    $ticket->update(['is_active' => false]);

                    return false;
                }

                $ticket->delete();

                return true;
            });
        } catch (QueryException $exception) {
            if (! $this->isForeignKeyConstraintViolation($exception)) {
                throw $exception;
            }

            DB::transaction(function () use ($ticket): void {
                $ticket = Product::query()->lockForUpdate()->findOrFail($ticket->id);
                $this->ensureTicket($ticket);
                $ticket->update(['is_active' => false]);
            });

            $deleted = false;
        }

        $message = $deleted
            ? 'Tiket berhasil dihapus.'
            : 'Tiket digunakan, sehingga statusnya dinonaktifkan.';

        return redirect()->route('management.tickets.index')->with('status', $message);
    }

    private function ticketRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price_weekday' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'price_holiday' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
        ];
    }

    private function ensureTicket(Product $ticket): void
    {
        abort_unless($ticket->category === 'tiket_umum', 404);
    }

    private function isReferenced(Product $ticket): bool
    {
        foreach (['orders', 'school_requests'] as $table) {
            if (Schema::hasTable($table)
                && Schema::hasColumn($table, 'product_id')
                && DB::table($table)->where('product_id', $ticket->id)->exists()) {
                return true;
            }
        }

        return false;
    }

    private function isForeignKeyConstraintViolation(QueryException $exception): bool
    {
        $errorInfo = $exception->errorInfo ?? [];
        $sqlState = (string) ($errorInfo[0] ?? $exception->getCode());
        $driverCode = (int) ($errorInfo[1] ?? 0);
        $message = strtolower($exception->getMessage());

        return $sqlState === '23503'
            || in_array($driverCode, [1451, 1452, 547], true)
            || ($sqlState === '23000' && str_contains($message, 'foreign key'))
            || ($driverCode === 19 && str_contains($message, 'foreign key'));
    }

    public function packages(): View
    {
        return view('management.packages.index', [
            'packages' => Product::query()->whereIn('category', ['paket_rombongan', 'paket_sekolah'])->orderBy('category')->orderBy('name')->paginate(15),
        ]);
    }

    public function createPackage(): View
    {
        return view('management.packages.create');
    }

    public function storePackage(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->packageRules());
        $category = $validated['category'];
        $validated['min_quantity'] = $category === 'paket_rombongan' ? 10 : 30;
        $validated['is_active'] = true;

        Product::create($validated);

        return redirect()->route('management.packages.index')->with('status', 'Paket berhasil dibuat.');
    }

    public function editPackage(Product $package): View
    {
        $this->ensurePackage($package);

        return view('management.packages.edit', ['package' => $package]);
    }

    public function updatePackage(Request $request, Product $package): RedirectResponse
    {
        $this->ensurePackage($package);
        $validated = $request->validate($this->packageRules(true));
        $category = $validated['category'];
        $validated['min_quantity'] = $category === 'paket_rombongan' ? 10 : 30;
        $package->update($validated);

        return redirect()->route('management.packages.index')->with('status', 'Paket berhasil diperbarui.');
    }

    public function destroyPackage(Product $package): RedirectResponse
    {
        $this->ensurePackage($package);

        if ($this->isReferenced($package)) {
            $package->update(['is_active' => false]);
            $message = 'Paket digunakan, sehingga statusnya dinonaktifkan.';
        } else {
            $package->delete();
            $message = 'Paket berhasil dihapus.';
        }

        return redirect()->route('management.packages.index')->with('status', $message);
    }

    private function packageRules(bool $updating = false): array
    {
        return [
            'category' => ['required', 'in:paket_rombongan,paket_sekolah'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'terms_and_conditions' => ['nullable', 'string'],
            'price_weekday' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'price_holiday' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            ...($updating ? ['is_active' => ['required', 'boolean']] : []),
        ];
    }

    private function ensurePackage(Product $package): void
    {
        abort_unless(in_array($package->category, ['paket_rombongan', 'paket_sekolah'], true), 404);
    }
}
