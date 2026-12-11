<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /** 4.9 Login admin. */
    public function form(Request $request)
    {
        if ($request->user()?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('username', $kredensial['username'])->first();

        if (!$user) {
            // Username tidak ditemukan: cek apakah password cocok dengan akun lain
            $passwordCocokDenganAkunLain = User::all()->contains(
                fn($u) => Hash::check($kredensial['password'], $u->password)
            );

            return $this->gagal(
                $request,
                $passwordCocokDenganAkunLain
                ? 'Username salah.'
                : 'Username dan password salah.'
            );
        }

        if (!Hash::check($kredensial['password'], $user->password)) {
            return $this->gagal($request, 'Password salah.');
        }

        if ((int) $user->role_id !== (int) Role::ADMIN) {
            return $this->gagal($request, 'Akun ini tidak memiliki akses admin.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    private function gagal(Request $request, string $pesan)
    {
        return back()
            ->withInput($request->only('username'))
            ->with('error', $pesan);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Anda telah keluar.');
    }
}