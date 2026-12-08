<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Komunikasi;
use App\Models\Murid;
use Illuminate\Http\Request;

class KomunikasiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|integer',
            'pertanyaan' => 'required|array',
            'jawaban' => 'required|array',
            'next' => 'required',
        ]);

        $murid = Murid::where('nisn', session('murid_nisn'))->first();
        if (!$murid) {
            return redirect()->route('login.siswa')->withErrors([
                'nisn' => 'Silakan login terlebih dahulu sebagai siswa.',
            ]);
        }

        $nisn = $murid->nisn;
        $idKategori = $request->id_kategori;
        $pertanyaan = $request->pertanyaan;
        $jawaban = $request->jawaban;
        $nextLink = $request->next;

        if (count($pertanyaan) !== count($jawaban)) {
            return back()->with('error', 'Jumlah pertanyaan dan jawaban tidak sama.');
        }

        for ($index = 0; $index < count($pertanyaan); $index++) {
            Komunikasi::create([
                'nisn' => $nisn,
                'id_kategori' => $idKategori,
                'pertanyaan' => $pertanyaan[$index],
                'jawaban' => $jawaban[$index],
                'feedback_guru' => null,
                'feedback_baca' => 0,
                'datetime' => now(),
            ]);

            Feedback::create([
                'nisn' => $nisn,
                'id_kategori' => $idKategori,
                'pertanyaan' => $pertanyaan[$index],
                'jawaban' => $jawaban[$index],
                'tipe_aktivitas' => 'mengkomunikasikan',
                'datetime' => now(),
                'feedback_guru' => null,
                'feedback_baca' => 0,
            ]);
        }

        return redirect()->route($nextLink)->with('success', 'Jawaban mengkomunikasikan berhasil dikirim!');
    }
}
