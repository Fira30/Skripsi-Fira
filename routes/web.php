<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\TentangController;
use App\Http\Controllers\Public\CapaianBelajarController;
use App\Http\Controllers\Siswa\AuthController;
use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\KuisController;
use App\Http\Controllers\Siswa\EvaluasiController;
use App\Http\Controllers\Siswa\FeedbackController;
use App\Http\Controllers\Siswa\PresentasiController;
use App\Http\Controllers\Siswa\MenanyaController as SiswaMenanyaController;
use App\Http\Controllers\Siswa\KomunikasiController as SiswaKomunikasiController;
use App\Http\Controllers\Guru\AuthController as GuruAuthController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\DataSiswaController;
use App\Http\Controllers\Guru\NilaiController;
use App\Http\Controllers\Guru\KkmController;
use App\Http\Controllers\Guru\FeedbackController as FeedbackGuruController;
use App\Http\Controllers\Guru\CRUDKuisController;
// use App\Http\Controllers\Guru\LembarKerjaController;
use App\Http\Controllers\Guru\MenanyaController;
use App\Http\Controllers\Guru\KomunikasiController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [HomeController::class, 'index'])->name('home.index');

Route::get('/tentang', [TentangController::class, 'index'])->name('tentang.index');
Route::get('/capaian-pembelajaran', [CapaianBelajarController::class, 'index'])->name('cabel.index');

Route::get('/siswa/login', [AuthController::class, 'login'])->name('login.siswa');
Route::post('/siswa/login', [AuthController::class, 'login_post'])->name('login_post.siswa');
Route::get('/siswa/logout', [AuthController::class, 'logout'])->name('logout.siswa');
Route::get('/register', [AuthController::class, 'register'])->name('register.siswa');
Route::post('/register', [AuthController::class, 'register_post'])->name('register_post.siswa');
// Lupa password routes removed (feature disabled)

Route::get('/dashboard-siswa', [DashboardController::class, 'index'])->name('dashboard.siswa');

// ===== Materi 1: Peran Energi dalam Kehidupan =====
Route::get('/materi/pendahuluan', [DashboardController::class, 'materi_pendahuluan'])->name('materi.pendahuluan');
Route::get('/materi/mengamati', [DashboardController::class, 'materi_mengamati'])->name('materi.mengamati');
Route::get('/materi/menanya', [DashboardController::class, 'materi_menanya'])->name('materi.menanya');
Route::get('/materi/mencoba', [DashboardController::class, 'materi_mencoba'])->name('materi.mencoba');
Route::get('/materi/menalar', [DashboardController::class, 'materi_menalar'])->name('materi.menalar');
Route::get('/materi/mengkomunikasikan', [DashboardController::class, 'materi_mengkomunikasikan'])->name('materi.mengkomunikasikan');
Route::get('/materi/petunjuk-kuis', [DashboardController::class, 'materi_petunjuk_kuis'])->name('materi.petunjuk_kuis');

// ===== Materi 2: Energi Fosil =====
Route::get('/materi2/mengamati', [DashboardController::class, 'materi2_mengamati'])->name('materi2.mengamati');
Route::get('/materi2/menanya', [DashboardController::class, 'materi2_menanya'])->name('materi2.menanya');
Route::get('/materi2/mencoba', [DashboardController::class, 'materi2_mencoba'])->name('materi2.mencoba');
Route::get('/materi2/menalar', [DashboardController::class, 'materi2_menalar'])->name('materi2.menalar');
Route::get('/materi2/mengkomunikasikan', [DashboardController::class, 'materi2_mengkomunikasikan'])->name('materi2.mengkomunikasikan');
Route::get('/materi2/petunjuk_kuis', [DashboardController::class, 'materi2_petunjuk_kuis'])->name('materi2.petunjuk_kuis');

// ===== Materi 3: Energi Alternatif =====
Route::get('/materi3/mengamati', [DashboardController::class, 'materi3_mengamati'])->name('materi3.mengamati');
Route::get('/materi3/menanya', [DashboardController::class, 'materi3_menanya'])->name('materi3.menanya');
Route::get('/materi3/mencoba', [DashboardController::class, 'materi3_mencoba'])->name('materi3.mencoba');
Route::get('/materi3/menalar', [DashboardController::class, 'materi3_menalar'])->name('materi3.menalar');
Route::get('/materi3/mengkomunikasikan', [DashboardController::class, 'materi3_mengkomunikasikan'])->name('materi3.mengkomunikasikan');
Route::get('/materi3/petunjuk-kuis', [DashboardController::class, 'materi3_petunjuk_kuis'])->name('materi3.petunjuk_kuis');

// Menanya Siswa
Route::post('/menanya', [SiswaMenanyaController::class, 'store'])->name('menanya.store');
Route::post('/mengkomunikasikan', [SiswaKomunikasiController::class, 'store'])->name('komunikasi.siswa.store');

//  KUIS siswa
Route::get('materi/{id}/kuis', [KuisController::class, 'index'])->name('materi.kuis');
Route::post('materi/kuis', [KuisController::class, 'submit'])->name('kuis.submit');
Route::get('materi/{id}/kuis/hasil', [KuisController::class, 'hasil'])->name('kuis.hasil');

// Evaluasi
Route::get('/evaluasi', [EvaluasiController::class, 'index'])->name('evaluasi.index');
Route::get('/evaluasi/soal', [EvaluasiController::class, 'soal'])->name('evaluasi.soal');
Route::post('/evaluasi/submit', [EvaluasiController::class, 'submit'])->name('evaluasi.submit');
Route::get('/evaluasi/submit', [EvaluasiController::class, 'hasil'])->name('evaluasi.hasil');

// Feedback
Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');

// Presentasi Hasil Kerja
Route::get('/presentasi/data', [PresentasiController::class, 'getData'])->name('presentasi.data');
Route::get('/presentasi/cetak', [PresentasiController::class, 'cetak'])->name('presentasi.cetak');
Route::get('/presentasi/lembar-kerja/{nisn}', [PresentasiController::class, 'cetakLembarKerja'])->name('presentasi.lembar-kerja');

// ================= GURU =====================
Route::get('/guru/login', [GuruAuthController::class, 'login'])->name('login.guru');
Route::post('/guru/login', [GuruAuthController::class, 'login_post'])->name('login_post.guru');
Route::get('/guru/logout', [GuruAuthController::class, 'logout'])->middleware('auth')->name('logout.guru');

// Dashboard
Route::get('/dashboard-guru', [GuruDashboardController::class, 'index'])->middleware('auth.guru')->name('dashboard.guru');

// Protected Guru Routes
Route::middleware('auth.guru')->group(function () {
    // Kuis
    Route::get('/crud-kuis', [CRUDKuisController::class, 'index'])->name('kuis.index');
    Route::get('/crud-kuis/create', [CRUDKuisController::class, 'create'])->name('crud-kuis.create');
    Route::post('/crud-kuis', [CRUDKuisController::class, 'store'])->name('crud-kuis.store');
    Route::get('/crud-kuis/{id}', [CRUDKuisController::class, 'show'])->where('id', '[0-9]+')->name('crud-kuis.show');
    Route::get('/crud-kuis/{id}/edit', [CRUDKuisController::class, 'edit'])->where('id', '[0-9]+')->name('crud-kuis.edit');
    Route::put('/crud-kuis/{id}', [CRUDKuisController::class, 'update'])->where('id', '[0-9]+')->name('crud-kuis.update');
    Route::delete('/crud-kuis/{id}', [CRUDKuisController::class, 'destroy'])->where('id', '[0-9]+')->name('crud-kuis.destroy');

    // Data Siswa
    Route::get('/data-siswa', [DataSiswaController::class, 'index'])->name('data_siswa.index');
    Route::get('/data-siswa/{nisn}/edit', [DataSiswaController::class, 'edit'])->name('data_siswa.edit');
    Route::put('/data-siswa/{nisn}', [DataSiswaController::class, 'update'])->name('data_siswa.update');
    Route::delete('/data-siswa/{nisn}', [DataSiswaController::class, 'destroy'])->name('data_siswa.destroy');

    // Menampilkan Nilai Siswa
    Route::get('/nilai-siswa', [NilaiController::class, 'index'])->name('nilai.index');

    // Setting KKM
    Route::get('/kkm', [KkmController::class, 'index'])->name('kkm.index');
    Route::post('/kkm/update', [KkmController::class, 'update'])->name('kkm.update');

    // Setting Feedback
    Route::get('/feedback-guru', [FeedbackGuruController::class, 'index'])->name('feedback.guru.index');
    Route::get('/feedback-guru/topik/{id}', [FeedbackGuruController::class, 'topik'])->name('feedback.guru.topik');
    Route::post('/feedback-guru/simpan', [FeedbackGuruController::class, 'store'])->name('feedback.guru.store');

    // menanya
    Route::get('/menanya', [MenanyaController::class, 'index'])->name('menanya.index');
    Route::get('/menanya/export', [MenanyaController::class, 'export'])->name('menanya.guru.export');
    Route::get('/menanya/{id}/edit', [MenanyaController::class, 'edit'])->name('menanya.guru.edit');
    Route::put('/menanya/{id}', [MenanyaController::class, 'update'])->name('menanya.guru.update');
    Route::delete('/menanya/{id}', [MenanyaController::class, 'destroy'])->name('menanya.guru.destroy');

    // komunikasi
    Route::get('/komunikasi', [KomunikasiController::class, 'index'])->name('komunikasi.index');
    Route::get('/komunikasi/export', [KomunikasiController::class, 'export'])->name('komunikasi.guru.export');
    Route::get('/komunikasi/{id}/edit', [KomunikasiController::class, 'edit'])->name('komunikasi.edit');
    Route::put('/komunikasi/{id}', [KomunikasiController::class, 'update'])->name('komunikasi.update');
    Route::delete('/komunikasi/{id}', [KomunikasiController::class, 'destroy'])->name('komunikasi.destroy');
});
