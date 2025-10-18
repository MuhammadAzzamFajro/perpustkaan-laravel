<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    public function proseslogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Redirect to role-specific dashboard
            switch ($user->role) {
                case 'guru':
                    return redirect()->route('guru.dashboard');
                case 'siswa':
                    return redirect()->route('siswa.dashboard');
                case 'perpustakawan':
                    return redirect()->route('perpustakawan.dashboard');
                default:
                    return redirect()->intended('welcome');
            }
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);

    }


    public function showRegister()
    {
        return view('auth.register');
    }

    public function index()
    {
        return view('welcome', ['user' => Auth::user()]);
    }

    public function login()
    {
        return view('auth.login');

    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('login');
    }

    // Register
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:15|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:guru,siswa,perpustakawan,admin',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // Setelah register, arahkan ke login
        return redirect()->route('login')->with('success', 'Akun anda berhasil dibuat. Silakan login.');

    }

    public function dashboard()
    {
        $user = Auth::user();

        switch ($user->role) {
            case 'guru':
                return view('auth.guru-dashboard');
            case 'siswa':
                return view('siswa.dashboard.index');
            case 'perpustakawan':
                return view('perpustakawan.dashboard.index');
            default:
                return view('welcome');
        }
    }

}
