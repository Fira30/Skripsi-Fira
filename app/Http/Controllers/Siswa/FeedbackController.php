<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Murid;
use App\Models\Feedback;
use App\Models\HasilKuis;
use App\Models\Kkm;

class FeedbackController extends Controller
{
    public function index()
    {
        $murid = Murid::where('nisn', session('murid_nisn'))->first();
        if (!$murid) {
            return redirect()->route('login.siswa')->withErrors([
                'nisn' => 'Silakan login terlebih dahulu sebagai siswa.',
            ]);
        }
    
        $jumlah_feedback = 0;

        Feedback::where('nisn', $murid->nisn)
            ->where('feedback_baca', 0)
            ->whereNotNull('feedback_guru')
            ->update(['feedback_baca' => 1]);
    
        // Ambil nilai kuis per topik siswa
        $nilai_kuis1 = HasilKuis::where('nisn', $murid->nisn)->where('id_kategori', 1)->value('skor');
        $nilai_kuis2 = HasilKuis::where('nisn', $murid->nisn)->where('id_kategori', 2)->value('skor');
    
        // Ambil KKM per topik
        $kkm1 = Kkm::where('id_kategori', 1)->value('nilai_kkm');
        $kkm2 = Kkm::where('id_kategori', 2)->value('nilai_kkm');
    
        // Status terkunci?
        $topik2_locked = $nilai_kuis1 === null || $nilai_kuis1 < $kkm1;
        $topik3_locked = $nilai_kuis2 === null || $nilai_kuis2 < $kkm2;
    
        // Ambil data feedback lengkap
        $feedbacks = Feedback::with('kategori')
            ->where('nisn', $murid->nisn)
            ->orderBy('datetime', 'desc')
            ->paginate(15);
        
        // dd("hi");
        return view('pages.siswa.feedback.index', compact(
            'feedbacks', 'jumlah_feedback', 'topik2_locked', 'topik3_locked'
        ));
    }

}
