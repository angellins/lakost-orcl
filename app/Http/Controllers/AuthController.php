<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // ============================================================
    // HALAMAN PILIH ROLE
    // ============================================================

    /**
     * Tampilkan halaman pemilihan role
     */
    public function showRoleSelection()
    {
        // Jika sudah login, redirect ke dashboard masing-masing
        if (Auth::check()) {
            return redirect()->route(Auth::user()->getDashboardRoute());
        }

        return view('auth.role-selection');
    }

    // ============================================================
    // LOGIN FORM
    // ============================================================

    /**
     * Tampilkan form login sesuai role
     */
    public function showLoginForm(string $role)
    {
        $allowedRoles = ['admin', 'owner', 'penyewa'];

        if (!in_array($role, $allowedRoles)) {
            return redirect()->route('login.role')
                ->with('error', 'Role tidak valid.');
        }

        if (Auth::check()) {
            return redirect()->route(Auth::user()->getDashboardRoute());
        }

        return view('auth.login', compact('role'));
    }

    // ============================================================
    // PROSES LOGIN
    // ============================================================

    /**
     * Proses autentikasi login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,owner,penyewa',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'role.required'     => 'Role wajib dipilih.',
            'role.in'           => 'Role tidak valid.',
        ]);

        $credentials = $request->only('email', 'password');
        $role        = $request->input('role');

        // Cek user berdasarkan email & role
        $user = User::where('email', $request->email)
                    ->where('role', $role)
                    ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'Email, password, atau role tidak cocok.',
            ]);
        }

        // Login user
        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        // Redirect ke dashboard sesuai role
        return redirect()->route($user->getDashboardRoute())
            ->with('success', 'Selamat datang, ' . $user->name . '!');
    }

    // ============================================================
    // LOGOUT
    // ============================================================

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.role')
            ->with('success', 'Anda telah berhasil logout.');
    }

    // ============================================================
    // REGISTER (Opsional - untuk Owner/Penyewa baru)
    // ============================================================

    public function showRegisterForm(string $role = 'penyewa')
    {
        $allowedRoles = ['owner', 'penyewa'];
        if (!in_array($role, $allowedRoles)) {
            $role = 'penyewa';
        }

        return view('auth.register', compact('role'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'required|in:owner,penyewa',
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        Auth::login($user);

        return redirect()->route($user->getDashboardRoute())
            ->with('success', 'Akun berhasil dibuat! Selamat datang, ' . $user->name . '!');
    }
}
