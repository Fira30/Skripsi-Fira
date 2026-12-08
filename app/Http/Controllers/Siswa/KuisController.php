<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Murid;
use App\Models\Kuis;
use App\Models\Feedback;
use App\Models\HasilKuis;
use App\Models\Kkm;

class KuisController extends Controller
{
    public function index($id_kategori)
    {
        $murid = Murid::where('nisn', session('murid_nisn'))->first();
        if (!$murid) {
            return redirect()->route('login.siswa')->withErrors([
                'nisn' => 'Silakan login terlebih dahulu sebagai siswa.',
            ]);
        }
        $nisn = $murid->nisn;
    
        // Hitung feedback belum dibaca
        $jumlah_feedback = Feedback::where('nisn', $nisn)
            ->where('feedback_baca', 0)
            ->whereNotNull('feedback_guru')
            ->count();
    
        // Ambil skor kuis siswa per topik
        $nilai_kuis1 = HasilKuis::where('nisn', $nisn)->where('id_kategori', 1)->value('skor');
        $nilai_kuis2 = HasilKuis::where('nisn', $nisn)->where('id_kategori', 2)->value('skor');
    
        // Ambil KKM per topik
        $kkm1 = Kkm::where('id_kategori', 1)->value('nilai_kkm');
        $kkm2 = Kkm::where('id_kategori', 2)->value('nilai_kkm');
    
        // Tentukan apakah topik 2 dan 3 dikunci
        $topik2_locked = $nilai_kuis1 === null || $nilai_kuis1 < $kkm1;
        $topik3_locked = $nilai_kuis2 === null || $nilai_kuis2 < $kkm2;
    
        // Ambil pertanyaan dari Kuis (id_kategori = 1 / topik 1)
        $questions = Kuis::where('id_kategori', $id_kategori)
            ->select('id_kuis', 'id_kategori', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d')
            ->get();
        $link = null;
        if($id_kategori==1){
            $link = 'pages.siswa.materi.topik1.kuis';
        }else if($id_kategori==2){
            $link = 'pages.siswa.materi.topik2.kuis';
        }else{
            $link = 'pages.siswa.materi.topik3.kuis';
        }
    
        return view($link, [
            'siswa' => $murid,
            'questions' => $questions,
            'jumlah_feedback' => $jumlah_feedback,
            'topik2_locked' => $topik2_locked,
            'topik3_locked' => $topik3_locked,
        ]);
    }    

    public function submit(Request $request)
    {
        $jawaban = [];
        $kategori = $request->id_kategori;

        // Loop semua jawaban dari form
        foreach ($request->except('_token') as $key => $value) {
            $index = intval(substr($key, 1)); // ambil nomor pertanyaan dari 'q0', 'q1', dst
            $jawaban[$index + 1] = strtolower($value); // simpan dalam array dengan id_kuis = index + 1
        }

        // Kirim ke halaman hasil tanpa session (opsional: bisa kirim pakai query parameter atau view langsung)
        return redirect()->route('kuis.hasil', ['id' => $kategori])->with('jawaban', $jawaban);
    }

    public function hasil($id_kategori)
    {
        $murid = Murid::where('nisn', session('murid_nisn'))->first();
        if (!$murid) {
            return redirect()->route('login.siswa')->withErrors([
                'nisn' => 'Silakan login terlebih dahulu sebagai siswa.',
            ]);
        }
        $nisn = $murid->nisn;
    
        // Ambil jawaban dari session
        $jawaban = session()->get('jawaban');
        
    
        if (!$jawaban) {
            return redirect()->route('materi.petunjuk_kuis')->with('error', 'Tidak ada jawaban ditemukan.');
        }
    
        // Ambil jawaban benar dari DB
        $jawaban_benar_db = Kuis::where('id_kategori', $id_kategori)->pluck('jawaban_benar', 'id_kuis')->toArray();
        $jawaban_benar = [];
        $bantu=0;
        foreach ($jawaban_benar_db as $index => $value) {
            $jawaban_benar[$bantu + 1] = $value;
            $bantu+=1;
        }

        // dd($jawaban);
        
        // Hitung skor
        $skor = 0;
        foreach ($jawaban as $index => $opsi) {
            if (isset($jawaban_benar[$index]) && $jawaban_benar[$index] === $opsi) {
                $skor += 10;
            }
        }
    
        // Ambil nilai KKM
        $kkm = Kkm::where('id_kategori', $id_kategori)->value('nilai_kkm');
        $canProceed = $skor >= $kkm;
    
        // Simpan ke tabel hasil_kuis
        HasilKuis::create([
            'nisn' => $nisn,
            'id_kategori' => $id_kategori,
            'skor' => $skor,
            'tanggal' => now()->toDateString(),
            'waktu' => now()->toTimeString(),
        ]);

        // Hitung feedback belum dibaca
        $jumlah_feedback = Feedback::where('nisn', $nisn)
            ->where('feedback_baca', 0)
            ->whereNotNull('feedback_guru')
            ->count();
    
        // Ambil skor kuis siswa per topik
        $nilai_kuis1 = HasilKuis::where('nisn', $nisn)->where('id_kategori', 1)->value('skor');
        $nilai_kuis2 = HasilKuis::where('nisn', $nisn)->where('id_kategori', 2)->value('skor');
    
        // Ambil KKM per topik
        $kkm1 = Kkm::where('id_kategori', 1)->value('nilai_kkm');
        $kkm2 = Kkm::where('id_kategori', 2)->value('nilai_kkm');
    
        // Tentukan apakah topik 2 dan 3 dikunci
        $topik2_locked = $nilai_kuis1 === null || $nilai_kuis1 < $kkm1;
        $topik3_locked = $nilai_kuis2 === null || $nilai_kuis2 < $kkm2;

        if($id_kategori==1){
            $link = 'pages.siswa.materi.topik1.hasil_kuis';
        }else if($id_kategori==2){
            $link = 'pages.siswa.materi.topik2.hasil_kuis';
        }else{
            $link = 'pages.siswa.materi.topik3.hasil_kuis';
        }
    
        return view($link, [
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
