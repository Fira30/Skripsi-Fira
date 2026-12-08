<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Murid;
use App\Models\Kuis;
use App\Models\Feedback;
use App\Models\HasilKuis;
use App\Models\Kkm;

class EvaluasiController extends Controller
{
    // Halaman Petunjuk Evaluasi
    public function index()
    {
        $murid = Murid::where('nisn', session('murid_nisn'))->first();
        if (!$murid) {
            return redirect()->route('login.siswa')->withErrors([
                'nisn' => 'Silakan login terlebih dahulu sebagai siswa.',
            ]);
        }

        $jumlah_feedback = Feedback::where('nisn', $murid->nisn)
            ->where('feedback_baca', 0)
            ->whereNotNull('feedback_guru')
            ->count();

        return view('pages.siswa.evaluasi.petunjuk_evaluasi', [
            'murid' => $murid,
            'jumlah_feedback' => $jumlah_feedback,
        ]);
    }

    // Halaman Soal Evaluasi
    public function soal()
    {
        $murid = Murid::where('nisn', session('murid_nisn'))->first();
        if (!$murid) {
            return redirect()->route('login.siswa')->withErrors([
                'nisn' => 'Silakan login terlebih dahulu sebagai siswa.',
            ]);
        }
        $nisn = $murid->nisn;

        $jumlah_feedback = Feedback::where('nisn', $murid->nisn)
            ->where('feedback_baca', 0)
            ->whereNotNull('feedback_guru')
            ->count();
        
        // Ambil nilai kuis per topik siswa
        $nilai_kuis1 = HasilKuis::where('nisn', $murid->nisn)->where('id_kategori', 1)->value('skor');
        $nilai_kuis2 = HasilKuis::where('nisn', $murid->nisn)->where('id_kategori', 2)->value('skor');
    
        // Ambil KKM per topik
        $kkm1 = Kkm::where('id_kategori', 1)->value('nilai_kkm');
        $kkm2 = Kkm::where('id_kategori', 2)->value('nilai_kkm');
    
        // Status terkunci?
        $topik2_locked = $nilai_kuis1 === null || $nilai_kuis1 < $kkm1;
        $topik3_locked = $nilai_kuis2 === null || $nilai_kuis2 < $kkm2;

        // ambil pertanyaan kuis berdasarkan id_kategori 4 (EVALUASI)
        $questions = Kuis::where('id_kategori', 4)->get();

        return view('pages.siswa.evaluasi.index', [
            'siswa' => $murid,
            'questions' => $questions,
            'totalQuestions' => $questions->count(),
            'jumlah_feedback' => $jumlah_feedback,
            'topik2_locked' => $topik2_locked,
            'topik3_locked' => $topik3_locked,
        ]);
    }

    public function submit(Request $request)
    {
        $jawaban = [];

        // Loop semua jawaban dari form
        foreach ($request->except('_token') as $key => $value) {
            $index = intval(substr($key, 1)); // ambil nomor pertanyaan dari 'q0', 'q1', dst
            $jawaban[$index + 1] = strtolower($value); // simpan dalam array dengan id_kuis = index + 1
        }

        // Kirim ke halaman hasil tanpa session (opsional: bisa kirim pakai query parameter atau view langsung)
        return redirect()->route('evaluasi.hasil')->with('jawaban', $jawaban);
    }

    public function hasil()
    {
        // Ambil user login dan murid terkait
        $murid = Murid::where('nisn', session('murid_nisn'))->first();
        if (!$murid) {
            return redirect()->route('login.siswa')->withErrors([
                'nisn' => 'Silakan login terlebih dahulu sebagai siswa.',
            ]);
        }
        $nisn = $murid->nisn;
        
        // Ambil jawaban dari session
        $jawaban = session()->get('jawaban');
        // dd($jawaban);
    
        // Ambil jawaban benar dari DB berdasarkan id_kategori
        $jawaban_benar_db = Kuis::where('id_kategori', 4)
                                ->pluck('jawaban_benar', 'id_kuis')
                                ->toArray();
    
        // Mapping index soal (1, 2, 3, ...) ke id_kuis
        $jawaban_benar = [];
        $index = 1;
        foreach ($jawaban_benar_db as $id_kuis => $jawaban_benar_kuis) {
            $jawaban_benar[$index] = $jawaban_benar_kuis;
            $index+=1;
        }
        // dd($jawaban);
        // Hitung skor dari jawaban user
        $skor = 0;
        foreach ($jawaban as $i => $opsi) {
            if (isset($jawaban_benar[$i]) && $jawaban_benar[$i] === $opsi) {
                $skor += 5;
            }
        }
    
        // Ambil nilai KKM berdasarkan kategori
        $kkm = Kkm::where('id_kategori', 4)->value('nilai_kkm');
        $canProceed = $skor >= $kkm;
    
        // Simpan ke tabel hasil_kuis
        HasilKuis::create([
            'nisn' => $nisn,
            'id_kategori' => 4,
            'skor' => $skor,
            'tanggal' => now()->toDateString(),
            'waktu' => now()->toTimeString(),
        ]);
    
        // Cek feedback yang belum dibaca
        $jumlah_feedback = Feedback::where('nisn', $nisn)
            ->where('feedback_baca', 0)
            ->whereNotNull('feedback_guru')
            ->count();
    
        // Cek skor kuis sebelumnya (topik 1 dan 2)
        $nilai_kuis1 = HasilKuis::where('nisn', $nisn)->where('id_kategori', 1)->value('skor');
        $nilai_kuis2 = HasilKuis::where('nisn', $nisn)->where('id_kategori', 2)->value('skor');
    
        // Cek KKM topik 1 dan 2
        $kkm1 = Kkm::where('id_kategori', 1)->value('nilai_kkm');
        $kkm2 = Kkm::where('id_kategori', 2)->value('nilai_kkm');
    
        // Tentukan status terkunci
        $topik2_locked = $nilai_kuis1 === null || $nilai_kuis1 < $kkm1;
        $topik3_locked = $nilai_kuis2 === null || $nilai_kuis2 < $kkm2;
    
        // Kirim data ke view
        return view('pages.siswa.evaluasi.hasil', [
            'murid' => $murid,
            'skor' => $skor,
            'kkm' => $kkm,
            'canProceed' => $canProceed,
            'jumlah_feedback' => $jumlah_feedback,
            'topik2_locked' => $topik2_locked,
            'topik3_locked' => $topik3_locked,
        ]);
    }
}
