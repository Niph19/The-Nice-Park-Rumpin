<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffAccountController extends Controller
{
    public function index(): View
    {
        return view('management.staff.index', [
            'staff' => User::query()->where('role', 'petugas')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('management.staff.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            ...$validated,
            'role' => 'petugas',
            'is_active' => true,
        ]);

        return redirect()->route('management.staff.index')->with('status', 'Akun petugas berhasil dibuat.');
    }

    public function edit(User $staff): View
    {
        $this->ensurePetugas($staff);

        return view('management.staff.edit', ['staff' => $staff]);
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        $this->ensurePetugas($staff);

        if ($request->has('is_active')) {
            $validated = $request->validate(['is_active' => ['required', 'boolean']]);
            $staff->update(['is_active' => $validated['is_active']]);

            return redirect()->route('management.staff.index')->with('status', 'Status akun petugas diperbarui.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff)],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $staff->update($validated);

        return redirect()->route('management.staff.index')->with('status', 'Akun petugas berhasil diperbarui.');
    }

    private function ensurePetugas(User $staff): void
    {
        abort_unless($staff->role === 'petugas', 404);
    }
}
