<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Murid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private const NAMA_SEKOLAH = 'SMPN 27 Banjarmasin';

    public function login()
    {
        return view('pages.siswa.auth.login');
    }

    public function login_post(Request $request)
    {
        $request->validate([
            'nisn' => 'required',
            'password' => 'required',
        ]);

        $murid = Murid::where('nisn', $request->nisn)->first();

        if ($murid && Hash::check($request->password, $murid->password)) {
            $request->session()->put('murid_nisn', $murid->nisn);
            $request->session()->regenerate();
            return redirect()->route('dashboard.siswa')
                ->withCookie(cookie()->forever('murid_nisn', $murid->nisn));
        }

        return back()->withErrors([
            'nisn' => 'NISN atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('murid_nisn');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home.index')
            ->with('success', 'Anda telah berhasil keluar.')
            ->withoutCookie('murid_nisn');
    }

    public function register()
    {
        return view('pages.siswa.auth.register');
    }

    public function register_post(Request $request)
    {
        $request->validate([
            'nisn' => ['required', 'regex:/^[0-9]+$/', 'unique:murid,nisn'],
            'nama' => 'required',
            'password' => 'required',
            'kelas' => 'required',
        ]);

        Murid::create([
            'user_id' => 0,
            'nisn' => $request->nisn,
            'nama_lengkap' => $request->nama,
            'password' => Hash::make($request->password),
            'sekolah' => self::NAMA_SEKOLAH,
            'kelas' => $request->kelas,
        ]);

        return redirect()->route('login.siswa')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function forgotPassword()
    {
        return view('pages.siswa.auth.lupa_password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'nisn' => ['required', 'regex:/^[0-9]+$/'],
            'password' => ['required', 'confirmed'],
        ]);

        $murid = Murid::where('nisn', $request->nisn)->first();
        if (!$murid) {
            return back()->withErrors(['nisn' => 'NISN tidak ditemukan.'])->withInput();
        }

        $murid->password = Hash::make($request->password);
        $murid->save();

        return redirect()->route('login.siswa')->with('success', 'Password berhasil direset. Silakan login kembali.');
    }
}
