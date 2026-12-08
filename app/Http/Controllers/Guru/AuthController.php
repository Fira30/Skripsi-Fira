<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Guru;

class AuthController extends Controller
{
    public function login()
    {
        return view('pages.guru.auth.login');
    }

    public function login_post(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'password' => 'required',
        ]);
        
        $guru = Guru::where('nip', $request->nip)->first();
        // dd($guru->nip);

        if ($guru && Hash::check($request->password, $guru->password)) {
            Auth::login($guru->user);
            // dd("hii");
            return redirect()->route('dashboard.guru');
        }else{
            // dd("hi");
        }

        return back()->withErrors([
            'nip' => 'NIP atau password salah.',
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home.index')->with('success', 'Anda telah berhasil keluar.');
    }
}
