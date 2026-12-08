<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\Murid;
use App\Models\User;

class MenanyaController extends Controller
{
    public function store(Request $request)
{
    // Validasi input
    $request->validate([
        'id_kategori' => 'required|integer',
        'pertanyaan' => 'required|array',
        'jawaban' => 'required|array',
        'tipe_aktivitas' => 'nullable|in:menanya,mengkomunikasikan',
    ]);

    // Ambil nisn dari user yang sedang login
    $nisn = auth()->user()->murid->nisn ?? null;

    // Jika user tidak punya relasi ke murid (antisipasi error)
    if (!$nisn) {
        return back()->withErrors(['nisn' => 'NISN tidak ditemukan untuk pengguna ini.']);
    }

    // Tentukan tipe_aktivitas - default ke 'menanya' jika tidak dikirim
    $tipe_aktivitas = $request->tipe_aktivitas ?? 'menanya';

    // Simpan setiap pertanyaan dan jawaban ke tabel feedback
    foreach ($request->pertanyaan as $index => $pertanyaan) {
        Feedback::create([
            'id_kategori' => $request->id_kategori,
            'pertanyaan'  => $pertanyaan,
            'jawaban'     => $request->jawaban[$index] ?? '',
            'nisn'        => $nisn,                // <- penting
            'id_user'     => auth()->id(),         // opsional, kalau tabel punya kolom ini
            'tipe_aktivitas' => $tipe_aktivitas,
        ]);
    }

    // Redirect ke halaman berikutnya sesuai 'next' dari form
    return redirect()->route($request->next)->with('success', 'Data berhasil disimpan!');
}

   public function index()
{
    // Ambil data dengan eager loading relasi siswa
    $menanyas = Feedback::with('siswa')
                  ->where('tipe_aktivitas', 'menanya')
                  ->orderBy('id_feedback', 'desc')
                  ->paginate(10);
    
    $murids = Murid::paginate(15);
    
    return view('pages.guru.menanya.index', compact('menanyas', 'murids'));
}

    public function edit($id_feedback)
    {
        $menanya = Feedback::findOrFail($id_feedback);
        return view('pages.guru.menanya.edit', compact('menanya'));
    }

    public function update(Request $request, $id_feedback)
    {
        $menanya = Feedback::findOrFail($id_feedback);
        $menanya->nilai = $request->nilai;
        $menanya->feedback_guru = $request->feedback_guru;
        $menanya->save();
        return redirect()->route('menanya.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id_feedback)
    {
        $menanya = Feedback::findOrFail($id_feedback);
        $menanya->delete();
        return redirect()->route('menanya.index')->with('success', 'Data berhasil dihapus!');
    }

    public function export()
    {
        // Ambil data sebagai collection
        $collection = Feedback::with('siswa')
                      ->where('tipe_aktivitas', 'menanya')
                      ->get();

        // Buat CSV
        $filename = 'menanya_' . date('Y-m-d_H-i-s') . '.csv';
        $csv = "NISN,Nama Lengkap,Kategori,Pertanyaan,Jawaban,Tanggal\n";
        
        foreach ($collection as $menanya) {
            $kategori = 'Bab ' . $menanya->id_kategori . ': Menanya';
            
            // Escape nilai untuk CSV
            $nisn = '"' . str_replace('"', '""', $menanya->nisn) . '"';
            $nama = '"' . str_replace('"', '""', $menanya->siswa->nama_lengkap ?? '-') . '"';
            $pertanyaan = '"' . str_replace('"', '""', $menanya->pertanyaan) . '"';
            $jawaban = '"' . str_replace('"', '""', $menanya->jawaban) . '"';
            $tanggal = $menanya->datetime ?? '';
            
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
