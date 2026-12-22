<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    use HandlesUploads;

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (! $user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Anda saat ini dinonaktifkan. Hubungi Super Administrator Prodi.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            $user->update(['last_login_at' => now()]);

            ActivityLog::record('login', 'Autentikasi', "Masuk ke portal kontrol Prodi sebagai {$user->role_label}.", $user->name);

            return redirect()->intended(route('dashboard.index'))
                ->with('success', "Selamat datang kembali, {$user->name}.");
        }

        return back()->withErrors([
            'email' => 'Kombinasi email dan kata sandi tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            ActivityLog::record('logout', 'Autentikasi', 'Keluar dari sesi portal kontrol Prodi.', Auth::user()->name);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function editAccount(): View
    {
        return view('dashboard.account', [
            'user' => Auth::user(),
        ]);
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'position' => ['nullable', 'string', 'max:150'],
            'nidn' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'current_password' => ['nullable', 'required_with:new_password', 'string'],
            'new_password' => ['nullable', 'confirmed', Password::min(6)],
        ]);

        if (! empty($validated['new_password'])) {
            if (! Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
            }
            $user->password = $validated['new_password'];
        }

        if ($request->hasFile('avatar')) {
            $upload = $this->uploadPublicFile($request->file('avatar'), 'avatars', $user->avatar);
            $user->avatar = $upload['path'];
        }

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'position' => $validated['position'] ?? null,
            'nidn' => $validated['nidn'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ])->save();

        ActivityLog::record('update', 'Akun Saya', 'Memperbarui profil akun pengelola.', $user->name);

        return back()->with('success', 'Profil akun Anda berhasil diperbarui.');
    }
}
