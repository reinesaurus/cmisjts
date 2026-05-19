<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $request->email)
            ->where('status', 'ACTIVE')
            ->first();

        if (!$user) {
            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'Akun tidak ditemukan atau tidak aktif.',
                ]);
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withInput()->with('error', 'Password salah');
        }

        Auth::login($user);
        $request->session()->regenerate();

        if (in_array($user->role, ['SPV', 'ADMIN', 'SALES'])) {
            return redirect('/internal/dashboard');
        }

        if ($user->role === 'CUSTOMER') {
            return redirect('/customer/home');
        }

        Auth::logout();

        return redirect('/login')->with('error', 'Role akun tidak valid');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        /*
     * Supaya lebih aman, pesan dibuat umum.
     * Jika email terdaftar, link reset akan dikirim.
     * Jika tidak terdaftar, pengguna tetap melihat pesan yang sama.
     */
        return back()->with('success', 'Jika email terdaftar, link reset password telah dikirim.');
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login kembali.');
        }

        return back()->withInput($request->only('email'))
            ->with('error', 'Link reset password tidak valid atau sudah kedaluwarsa.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout');
    }
}
