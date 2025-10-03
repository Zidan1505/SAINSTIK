<?php

namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\MailSend;
use Session;

class RegisterController extends Controller
{
    public function create()
    {
        return view('register'); // view register kamu
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $str = Str::random(5);
        
        $details = [
            'nama' => $request->name,
            'email' => $request->email,
            'website' => 'www.Kost.com',
            'datetime' => date('Y-m-d H:i:s'),
            'token' => $str
        ];
        try {
            Mail::to($request->email)->send(    new MailSend($details));
            Session::flash('success', 'Link verifikasi telah dikrim ke Email Anda. Silahkan Cek Email Anda untuk Mengaktifkan Akun');
        } catch (\Throwable $th) {
            return back()->with('error', 'Gagal mengirim email verifikasi. Silahkan coba lagi.');
        }
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 0,
            'active' => 0,
            'token' => $str,
        ]);
        return view('tokenVerif')->with('success', 'Registrasi berhasil, silahkan cek email Anda untuk verifikasi akun.');
    }

    public function verify(Request $request)
    {
        $keyCheck = User::select('token')
                    ->where('token', $request->verify_key)
                    ->exists();
        
        if ($keyCheck) {
            User::where('token', $request->verify_key)
            ->update([
                'active' => 1,
                'token' => null
            ]);
            return redirect('login')->with('success',"Verifikasi Berhasil. Akun Anda sudah aktif.");
        }else{
            return view('tokenVerif')->with('error',"Token yang anda masukkan salah.");
        }
    }
}
