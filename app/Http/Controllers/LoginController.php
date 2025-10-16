<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordEmail;
use App\Models\PasswordResetToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login_proses(Request $request)
    {
        $request->validate([
            'email'    => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->route('admin.pemetaan');
        }

        return redirect()->route('login')->with('failed', 'Email atau Password salah');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Kamu Berhasil Logout');
    }

    public function register(Request $request)
    {
        return view('auth.register');
    }

    public function register_proses(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $data = [
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ];

        User::create($data);

        $login = $request->only('email', 'password');

        if (Auth::attempt($login)) {
            return redirect()->route('login')->with('success','Registrasi Berhasil');
        }

        return redirect()->route('login')->with('failed', 'Email atau Password salah');
    }

    public function reset_password(Request $request)
    {
        return view('auth.reset-password');
    }

    public function reset_password_proses(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        session(['reset_user_id' => $user->id]);

        return redirect()->route('validasi-reset-password')->with('success', 'Silakan buat password baru');
    }

    public function validasi_reset_password(Request $request)
    {
        $userId = session('reset_user_id');

        if (!$userId) {
            return redirect()->route('login')->with('failed', 'Session habis. Silakan mulai ulang.');
        }

        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login')->with('failed', 'User tidak ditemukan.');
        }

        return view('auth.validasi-reset-password', [
            'email' => $user->email,
        ]);
    }

    public function validasi_reset_password_proses(Request $request)
    {
        $customMessage = [
            'password.required' => 'Password tidak boleh kosong',
            'password.min'      => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ];

        $request->validate([
            'password' => 'required|min:6|confirmed',
        ], $customMessage);

        $userId = session('reset_user_id');

        if (!$userId) {
            return redirect()->route('login')->with('failed', 'Sesi tidak ditemukan');
        }

        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login')->with('failed', 'User tidak ditemukan');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        session()->forget('reset_user_id');

        return redirect()->route('login')->with('success', 'Password berhasil direset');
    }
}
