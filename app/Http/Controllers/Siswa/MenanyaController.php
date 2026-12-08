<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Murid;
use App\Models\Feedback;

class MenanyaController extends Controller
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
        $next_link = $request->next;

        if (count($pertanyaan) !== count($jawaban)) {
            return back()->with('error', 'Jumlah pertanyaan dan jawaban tidak sama.');
        }

        for ($i = 0; $i < count($pertanyaan); $i++) {
            Feedback::create([
                'nisn' => $nisn,
                'id_kategori' => $idKategori,
                'pertanyaan' => $pertanyaan[$i],
                'jawaban' => $jawaban[$i],
                'tipe_aktivitas' => 'menanya',
                'datetime' => now(),
                'feedback_guru' => null,
                'feedback_baca' => 0,
            ]);
        }

        return redirect()->route($next_link)->with('success', 'Pertanyaan dan jawaban berhasil dikirim!');
    }
}
