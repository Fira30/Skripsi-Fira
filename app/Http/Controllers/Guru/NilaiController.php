<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HasilKuis;
use App\Models\Murid;
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
{
    public function index()
    {
        $nilaiGrouped = HasilKuis::with('siswa')->with('kategori')->orderBy('id_kategori')->get()->groupBy('id_kategori');
        
        $groupedByKategori = [];
        foreach ($nilaiGrouped as $idKategori => $items) {
            $kategoriName = $items->first()->kategori->nama_kategori ?? 'Kategori Lainnya';
            $groupedByKategori[] = [
                'id_kategori' => $idKategori,
                'nama_kategori' => $kategoriName,
                'items' => $items
            ];
        }
        
        $totalNilai = HasilKuis::count();
        $averageScore = HasilKuis::avg('skor') ?? 0;
    
        return view('pages.guru.nilai.index', compact('groupedByKategori', 'totalNilai', 'averageScore'));
    }
}
