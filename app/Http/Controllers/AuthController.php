<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Memproses login Admin dan Manajer.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:Admin,Manajer'],
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::with('role')
            ->where('username', $validated['username'])
            ->first();

        if (
            !$user ||
            !$user->role ||
            $user->role->nama_role !== $validated['role'] ||
            !Hash::check($validated['password'], $user->password)
        ) {
            return back()
                ->withInput($request->only('role', 'username'))
                ->withErrors([
                    'login' => 'Username, password, atau role tidak sesuai.',
                ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    /**
     * Mengarahkan pengguna berdasarkan role.
     */
    private function redirectByRole(User $user)
    {
        if ($user->role?->nama_role === 'Admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role?->nama_role === 'Manajer') {
            return redirect()->route('manajer.dashboard');
        }

        Auth::logout();

        return redirect()->route('login');
    }

    /**
     * Logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
