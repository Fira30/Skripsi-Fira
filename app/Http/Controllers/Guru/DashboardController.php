<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Murid;
use App\Models\Feedback;
use App\Models\HasilKuis;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Check if user is authenticated
        if (!$user) {
            return redirect()->route('login.guru')->with('error', 'Silakan login terlebih dahulu');
        }
        
        $guru = $user->guru;
        
        // If guru not found, handle gracefully
        if (!$guru) {
            $guru = (object) ['nama_lengkap' => $user->name ?? 'Guru'];
        }
    
        $murid = Murid::all();
        $feedbacks = Feedback::all();

        $total_feedback_todo = Feedback::whereNull('feedback_guru')->count();
        $total_feedback_done = Feedback::whereNotNull('feedback_guru')->count();

        // Set total feedback todo count in session
        session(['session_feedback_todo' => $total_feedback_todo]);
        
        // Hitung jumlah kelas unik berdasarkan kombinasi sekolah dan kelas
        $jumlah_kelas = $murid->unique(fn ($item) => $item->sekolah . '-' . $item->kelas)->count();
    
        // Hitung jumlah murid
        $jumlah_murid = $murid->count();
    
        // Hitung rata-rata keaktifan (anggap kolom `keaktifan` itu int di tabel murid)
        // $rata_keaktifan = $murid->avg('keaktifan');
        // Hitung total keaktifan semua murid
        $total_keaktifan = 0;
        $total_kuis = 4; // total kategori kuis
    
        foreach ($murid as $m) {
            $kategori_dikerjakan = HasilKuis::where('nisn', $m->nisn)
                ->distinct('id_kategori')
                ->count('id_kategori');
    
            $persen_keaktifan = ($kategori_dikerjakan / $total_kuis) * 100;
            $total_keaktifan += $persen_keaktifan;
        }
    
        // Rata-rata keaktifan
        $rata_keaktifan = $jumlah_murid > 0 ? round($total_keaktifan / $jumlah_murid) : 0;
        // dd($rata_keaktifan);
        // $rata_keaktifan = round($rata_keaktifan); // dibulatkan
    
        return view('pages.guru.dashboard.index', compact(
            'guru',
            'jumlah_kelas',
            'jumlah_murid',
            'rata_keaktifan',
            'total_feedback_todo',
            'total_feedback_done'
        ));
    }
    
}
