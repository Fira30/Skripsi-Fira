<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Murid;
use App\Models\Feedback;
use App\Models\HasilKuis;
use App\Models\Kkm;

class DashboardController extends Controller
{
    private function renderMateri($viewPath)
    {
        $murid = Murid::where('nisn', session('murid_nisn'))->first();
        
        // Jika murid tidak ditemukan, redirect ke dashboard
        if (!$murid) {
            return redirect()->route('login.siswa')->withErrors([
                'nisn' => 'Silakan login terlebih dahulu sebagai siswa.',
            ]);
        }

        $jumlah_feedback = Feedback::where('nisn', $murid->nisn)
            ->where('feedback_baca', 0)
            ->whereNotNull('feedback_guru')
            ->count();
        // dd($jumlah_feedback);
        // Ambil nilai kuis per topik siswa
        $nilai_kuis1 = HasilKuis::where('nisn', $murid->nisn)->where('id_kategori', 1)->value('skor');
        $nilai_kuis2 = HasilKuis::where('nisn', $murid->nisn)->where('id_kategori', 2)->value('skor');
    
        // Ambil KKM per topik
        $kkm1 = Kkm::where('id_kategori', 1)->value('nilai_kkm');
        $kkm2 = Kkm::where('id_kategori', 2)->value('nilai_kkm');
    
        // Status terkunci?
        $topik2_locked = $nilai_kuis1 === null || $nilai_kuis1 < $kkm1;
        $topik3_locked = $nilai_kuis2 === null || $nilai_kuis2 < $kkm2;

        // Menu Materi
        $materi = [
            "Peran Energi dalam Kehidupan" => [
                "Pendahuluan" => route('materi.pendahuluan'),
                "Ayo Mengamati" => route('materi.mengamati'),
                "Ayo Menanya" => route('materi.menanya'),
                "Ayo Mencoba" => route('materi.mencoba'),
                "Ayo Menalar" => route('materi.menalar'),
                "Ayo Mengkomunikasikan" => route('materi.mengkomunikasikan'),
                "Kuis" => route('materi.petunjuk_kuis'),
            ],
            "Energi Fosil" => [
                "Ayo Mengamati" => route('materi2.mengamati'),
                "Ayo Menanya" => route('materi2.menanya'),
                "Ayo Mencoba" => route('materi2.mencoba'),
                "Ayo Menalar" => route('materi2.menalar'),
                "Ayo Mengkomunikasikan" => route('materi2.mengkomunikasikan'),
                "Kuis" => route('materi2.petunjuk_kuis'),
            ],
            "Energi Alternatif dan Sumbernya" => [
                "Ayo Mengamati" => route('materi3.mengamati'),
                "Ayo Menanya" => route('materi3.menanya'),
                "Ayo Mencoba" => route('materi3.mencoba'),
                "Ayo Menalar" => route('materi3.menalar'),
                "Ayo Mengkomunikasikan" => route('materi3.mengkomunikasikan'),
                "Kuis" => route('materi3.petunjuk_kuis'),
            ]
        ];
        // dd("hi");
        return view($viewPath, compact('jumlah_feedback', 'materi', 'murid', 'topik2_locked', 'topik3_locked'));
    }

    public function index()
    {
        return $this->renderMateri('pages.siswa.dashboard.index');
    }

    // === Peran Energi dalam Kehidupan ===
    public function materi_pendahuluan()
    {
        return $this->renderMateri('pages.siswa.materi.topik1.pendahuluan');
    }

    public function materi_mengamati()
    {
        return $this->renderMateri('pages.siswa.materi.topik1.mengamati');
    }

    public function materi_menanya()
    {
        return $this->renderMateri('pages.siswa.materi.topik1.menanya');
    }

    public function materi_mencoba()
    {
        return $this->renderMateri('pages.siswa.materi.topik1.mencoba');
    }

    public function materi_menalar()
    {
        return $this->renderMateri('pages.siswa.materi.topik1.menalar');
    }

    public function materi_mengkomunikasikan()
    {
        return $this->renderMateri('pages.siswa.materi.topik1.mengkomunikasikan');
    }

    public function materi_petunjuk_kuis()
    {
        return $this->renderMateri('pages.siswa.materi.topik1.petunjuk_kuis');
    }

    // === Energi Fosil ===
    public function materi2_mengamati()
    {
        return $this->renderMateri('pages.siswa.materi.topik2.mengamati');
    }

    public function materi2_menanya()
    {
        return $this->renderMateri('pages.siswa.materi.topik2.menanya');
    }

    public function materi2_mencoba()
    {
        return $this->renderMateri('pages.siswa.materi.topik2.mencoba');
    }

    public function materi2_menalar()
    {
        return $this->renderMateri('pages.siswa.materi.topik2.menalar');
    }

    public function materi2_mengkomunikasikan()
    {
        return $this->renderMateri('pages.siswa.materi.topik2.mengkomunikasikan');
    }

    public function materi2_petunjuk_kuis()
    {
        return $this->renderMateri('pages.siswa.materi.topik2.petunjuk_kuis');
    }


    // === Energi Alternatif dan Sumbernya ===
    public function materi3_mengamati()
    {
        return $this->renderMateri('pages.siswa.materi.topik3.mengamati');
    }

    public function materi3_menanya()
    {
        return $this->renderMateri('pages.siswa.materi.topik3.menanya');
    }

    public function materi3_mencoba()
    {
        return $this->renderMateri('pages.siswa.materi.topik3.mencoba');
    }

    public function materi3_menalar()
    {
        return $this->renderMateri('pages.siswa.materi.topik3.menalar');
    }

    public function materi3_mengkomunikasikan()
    {
        return $this->renderMateri('pages.siswa.materi.topik3.mengkomunikasikan');
    }

    public function materi3_petunjuk_kuis()
    {
        return $this->renderMateri('pages.siswa.materi.topik3.petunjuk_kuis');
    }

}
