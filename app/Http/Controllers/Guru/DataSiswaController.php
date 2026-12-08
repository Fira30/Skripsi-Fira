<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Murid;
use App\Models\User;

class DataSiswaController extends Controller
{
    private const NAMA_SEKOLAH = 'SMPN 27 Banjarmasin';

    public function index()
    {
        // Order by numeric part of `kelas` first (grade), then by full kelas (so letter groups)
        $murids = Murid::orderByRaw('CAST(kelas AS UNSIGNED) ASC, kelas ASC')->paginate(15);
        return view('pages.guru.data_siswa.index', compact('murids'));
    }

    public function edit($nisn)
    {
        $murid = Murid::where('nisn', $nisn)->firstOrFail();
        return view('pages.guru.data_siswa.edit', compact('murid'));
    }

    public function update(Request $request, $nisn)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'kelas' => 'required',
        ]);
        
        $murid = Murid::where('nisn', $nisn)->firstOrFail();
        // dd($murid-);
        
        // $murid->update($request->only('nama_lengkap', 'sekolah', 'kelas'));
        $murid->nama_lengkap = $request->nama_lengkap;
        $murid->sekolah = self::NAMA_SEKOLAH;
        $murid->kelas = $request->kelas;
        // dd("hi");
        $murid->save();
        return redirect()->route('data_siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy($nisn)
    {
        $murid = Murid::where('nisn', $nisn)->firstOrFail();
        $user = User::where('id', $murid->user_id)->firstOrFail();
        $murid->delete();
        $user->delete();
        return redirect()->route('data_siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}
