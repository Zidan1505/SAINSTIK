<?php

namespace App\Http\Controllers\Auth;

use App\Models\Kost;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;

class LoginController extends Controller
{
    // Metode untuk memproses login
    public function cek(Request $request)
    {
        // Validasi data input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            
        ]);

        // Cek kredensial pengguna
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
            'active' => 1,
        ])) {      
            return redirect('/info-kos');
        } else {
            // Autentikasi gagal
            return back()->with('loginError', 'Username atau password salah.');
        }
    }

    // Metode untuk logout
    public function logout(Request $request)
    {
        // Logout pengguna saat ini
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
