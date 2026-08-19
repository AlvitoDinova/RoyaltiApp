<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display paginated User Management list (Admin only).
     */
    public function index(Request $request): View
    {
        $users = User::search($request->input('search'))
            ->when($request->input('role'), fn($q, $r) => $q->where('role', $r))
            ->when($request->input('status'), fn($q, $s) => $q->where('status', $s))
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    /**
     * Show create user form.
     */
    public function create(): View
    {
        return view('users.create');
    }

    /**
     * Store a new user created by Admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:6', 'confirmed'],
            'role'                  => ['required', 'string', Rule::in(['admin', 'user'])],
            'status'                => ['required', 'string', Rule::in(['active', 'inactive'])],
        ], [
            'name.required'         => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah terdaftar.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
            'role.required'         => 'Role wajib dipilih.',
            'role.in'               => 'Role tidak valid.',
            'status.required'       => 'Status akun wajib dipilih.',
            'status.in'             => 'Status akun tidak valid.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        ActivityLog::record('Auth', 'Create User', "Admin membuat pengguna baru: {$user->name} ({$user->email} - {$user->role})");

        return redirect()->route('users.index')
            ->with('toast', [
                'title'   => 'Pengguna Berhasil Ditambahkan',
                'message' => "Akun {$user->name} ({$user->role}) berhasil dibuat.",
                'variant' => 'success',
            ]);
    }

    /**
     * Show edit user form.
     */
    public function edit(int $id): View
    {
        $user = User::findOrFail($id);

        return view('users.edit', compact('user'));
    }

    /**
     * Update existing user account.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password'              => ['nullable', 'string', 'min:6', 'confirmed'],
            'role'                  => ['required', 'string', Rule::in(['admin', 'user'])],
            'status'                => ['required', 'string', Rule::in(['active', 'inactive'])],
        ], [
            'name.required'         => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah digunakan pengguna lain.',
            'password.min'          => 'Password minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
            'role.required'         => 'Role wajib dipilih.',
            'status.required'       => 'Status akun wajib dipilih.',
        ]);

        // Prevent admin from demoting or deactivating their own currently logged-in account
        if (Auth::id() === $user->id) {
            if ($validated['role'] !== 'admin') {
                return back()->withInput()->withErrors(['role' => 'Anda tidak dapat mengubah role Anda sendiri dari Admin.']);
            }
            if ($validated['status'] !== 'active') {
                return back()->withInput()->withErrors(['status' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
            }
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        ActivityLog::record('Auth', 'Update User', "Admin memperbarui data pengguna: {$user->name} ({$user->email})");

        return redirect()->route('users.index')
            ->with('toast', [
                'title'   => 'Pengguna Berhasil Diperbarui',
                'message' => "Data akun {$user->name} berhasil diperbarui.",
                'variant' => 'success',
            ]);
    }

    /**
     * Delete user account.
     */
    public function destroy(int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if (Auth::id() === $user->id) {
            return redirect()->route('users.index')
                ->with('toast', [
                    'title'   => 'Gagal Dihapus',
                    'message' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.',
                    'variant' => 'danger',
                ]);
        }

        $name = $user->name;
        $user->delete();

        ActivityLog::record('Auth', 'Delete User', "Admin menghapus akun pengguna: {$name}");

        return redirect()->route('users.index')
            ->with('toast', [
                'title'   => 'Pengguna Dihapus',
                'message' => "Akun pengguna {$name} berhasil dihapus dari sistem.",
                'variant' => 'warning',
            ]);
    }
}
