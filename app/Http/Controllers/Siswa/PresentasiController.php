<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Komunikasi;
use App\Models\Murid;
use Illuminate\Http\Request;

class PresentasiController extends Controller
{
    public function getData(Request $request)
    {
        $id_kategori = $request->input('id_kategori', 5);
        
        // Ambil data siswa dengan komunikasi berdasarkan id_kategori
        $siswa = Murid::select('murid.nisn', 'murid.nama_lengkap', 'murid.kelas')
            ->join('komunikasi', 'murid.nisn', '=', 'komunikasi.nisn')
            ->where('komunikasi.id_kategori', $id_kategori)
            ->groupBy('murid.nisn', 'murid.nama_lengkap', 'murid.kelas')
            ->get();
        
        return response()->json($siswa);
    }
    
    public function cetak(Request $request)
    {
        $id_kategori = $request->input('id_kategori', 5);
        
        // Ambil data siswa dengan komunikasi berdasarkan id_kategori
        $siswa = Murid::select('murid.nisn', 'murid.nama_lengkap', 'murid.kelas')
            ->join('komunikasi', 'murid.nisn', '=', 'komunikasi.nisn')
            ->where('komunikasi.id_kategori', $id_kategori)
            ->groupBy('murid.nisn', 'murid.nama_lengkap', 'murid.kelas')
            ->get();
        
        return view('pages.siswa.presentasi.cetak', compact('siswa', 'id_kategori'));
    }
    
    public function cetakLembarKerja(Request $request, $nisn)
    {
        $id_kategori = $request->input('id_kategori', 5);
        
        // Ambil data siswa
        $siswa = Murid::where('nisn', $nisn)->first();
        
        // Ambil semua jawaban komunikasi siswa berdasarkan id_kategori
        $jawaban = Komunikasi::where('nisn', $nisn)
            ->where('id_kategori', $id_kategori)
            ->get();
        
        return view('pages.siswa.presentasi.lembar-kerja', compact('siswa', 'jawaban', 'id_kategori'));
    }
}
