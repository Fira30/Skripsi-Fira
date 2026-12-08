<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Komunikasi;
use App\Models\Murid;

class KomunikasiController extends Controller
{
    public function index()
    {
        // Ambil data dengan eager loading relasi siswa
        $komunikasis = Komunikasi::with('siswa')
                      ->orderBy('id_feedback', 'desc')
                      ->paginate(10);
        
        $murids = Murid::paginate(15);
        
        return view('pages.guru.komunikasi.index', compact('komunikasis', 'murids'));
    }

    public function edit($id_feedback)
    {
        $komunikasi = Komunikasi::findOrFail($id_feedback);
        return view('pages.guru.komunikasi.edit', compact('komunikasi'));
    }

    public function update(Request $request, $id_feedback)
    {
        $komunikasi = Komunikasi::findOrFail($id_feedback);
        $komunikasi->nilai = $request->nilai;
        $komunikasi->save();
        return redirect()->route('komunikasi.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id_feedback)
    {
        $komunikasi = Komunikasi::findOrFail($id_feedback);
        $komunikasi->delete();
        return redirect()->route('komunikasi.index')->with('success', 'Data berhasil dihapus!');
    }

    public function export()
    {
        // Ambil data sebagai collection
        $collection = Komunikasi::with('siswa')->get();

        // Buat CSV
        $filename = 'komunikasi_' . date('Y-m-d_H-i-s') . '.csv';
        $csv = "NISN,Nama Lengkap,Kategori,Pertanyaan,Jawaban,Tanggal\n";
        
        foreach ($collection as $komunikasi) {
            $kategori = 'Bab ' . $komunikasi->id_kategori . ': Mengkomunikasikan';
            
            // Escape nilai untuk CSV
            $nisn = '"' . str_replace('"', '""', $komunikasi->nisn) . '"';
            $nama = '"' . str_replace('"', '""', $komunikasi->siswa->nama_lengkap ?? '-') . '"';
            $pertanyaan = '"' . str_replace('"', '""', $komunikasi->pertanyaan) . '"';
            $jawaban = '"' . str_replace('"', '""', $komunikasi->jawaban) . '"';
            $tanggal = $komunikasi->datetime ?? '';
            
            $csv .= "{$nisn},{$nama},{$kategori},{$pertanyaan},{$jawaban},{$tanggal}\n";
        }
        
        return response()
            ->streamDownload(function() use ($csv) {
                echo $csv;
            }, $filename, [
                'Content-Type' => 'text/csv; charset=utf-8',
                'Content-Disposition' => 'attachment; filename=' . $filename,
            ]);
    }
    
}
