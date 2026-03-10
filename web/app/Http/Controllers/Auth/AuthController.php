<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\ValidEmailDomain;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman register
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi user baru
     * User pertama jadi admin, lainnya otomatis member
     */
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'full_name'     => 'required|string|max:255',
            'email'    => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
                new ValidEmailDomain()
            ],
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Tentukan role: user pertama otomatis jadi admin, sisanya member
        $isFirstUser = User::count() === 0;
        $role = $isFirstUser ? 'admin' : 'member';

        // Simpan user baru
        $user = User::create([
            'username'  => $request->username,
            'full_name' => $request->full_name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $role,
        ]);

        // Jika request dari API / Flutter
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Registrasi berhasil',
                'user'    => [
                    'id' => $user->user_id,
                    'username' => $user->username,
                    'full_name'=> $user->full_name,
                    'email' => $user->email,
                    'role'  => $user->role,
                ],
            ], 201);
        }

        // 🔁 Redirect ke login page (tidak langsung login)
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login untuk melanjutkan.');
    }

    /**
     * Tampilkan halaman login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses login user
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => [
                'required',
                'string',
                'email',
                new ValidEmailDomain()
            ],
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // 🔐 Set comprehensive session data
            session([
                'user_id' => $user->user_id,
                'username' => $user->username,
                'full_name' => $user->full_name,
                'email' => $user->email,
                'role' => $user->role,
                'login_time' => now(),
                'last_activity' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // 📝 Log login activity
            \App\Models\HistoryLog::create([
                'user_id' => $user->user_id,
                'action' => 'login',
                'description' => $user->full_name . ' logged in from ' . $request->ip(),
            ]);

            // Jika request dari API / Flutter
            if ($request->expectsJson() || $request->wantsJson()) {
                $token = $user->createToken('auth_token')->plainTextToken;
                return response()->json([
                    'success' => true,
                    'message' => 'Login berhasil',
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                    'user'    => [
                        'id' => $user->user_id,
                        'username' => $user->username,
                        'full_name'=> $user->full_name,
                        'email' => $user->email,
                        'role'  => $user->role,
                    ],
                ]);
            }

            // 🎉 Set welcome message based on time
            $hour = now()->format('H');
            $greeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
            $welcomeMessage = "{$greeting}, {$user->full_name}! Welcome back to your dashboard.";

            // Redirect ke dashboard sesuai role with welcome message
            return redirect()->intended(route('dashboard'))
                ->with('success', $welcomeMessage);
        }

        // Jika request dari API / Flutter
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.',
            ], 401);
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Proses logout user
     */
    public function logout(Request $request)
    {
        $user = Auth::user();

        // 📝 Log logout activity
        if ($user) {
            \App\Models\HistoryLog::create([
                'user_id' => $user->user_id,
                'action' => 'logout',
                'description' => $user->full_name . ' logged out',
            ]);
        }

        // Untuk API, hapus token
        if ($request->expectsJson() || $request->wantsJson()) {
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil.'
            ]);
        }

        // Untuk web, hancurkan session
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been successfully logged out. See you again!');
    }
}
