<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show clean Royalti App login form.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('dashboard')
                : redirect()->route('reports.index');
        }

        return view('auth.login');
    }

    /**
     * Process authentication attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        // Check if user exists & status
        $user = User::where('email', $credentials['email'])->first();

        if ($user && !$user->isActive()) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda telah dinonaktifkan. Silakan hubungi Administrator.']);
        }

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $remember)) {
            $request->session()->regenerate();

            $authUser = Auth::user();
            ActivityLog::record('Auth', 'Login', "User {$authUser->name} ({$authUser->role}) berhasil login");

            $targetRoute = $authUser->isAdmin() ? route('dashboard') : route('reports.index');

            if (!$authUser->isAdmin()) {
                $intended = session()->get('url.intended');
                if ($intended && !str_contains($intended, '/reports') && !str_contains($intended, '/calculator')) {
                    session()->forget('url.intended');
                }
            }

            return redirect()->intended($targetRoute)
                ->with('toast', [
                    'title'   => 'Selamat Datang Kembali',
                    'message' => "Halo {$authUser->name}, Anda berhasil masuk sebagai " . strtoupper($authUser->role) . ".",
                    'variant' => 'success',
                ]);
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }

    /**
     * Invalidate session and logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        $userName = Auth::user()?->name ?? 'User';

        ActivityLog::record('Auth', 'Logout', "User {$userName} logout dari sistem");

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('toast', [
                'title'   => 'Logout Berhasil',
                'message' => 'Anda telah keluar dari sistem Royalti App secara aman.',
                'variant' => 'info',
            ]);
    }
}
