<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kuis;
use App\Models\KategoriKuis;

class CRUDKuisController extends Controller
{
    public function index()
    {
        $kuis = Kuis::with('kategori')->paginate(15);
        $totalKuis = Kuis::count();
        $totalKategori = KategoriKuis::count();
        return view('pages.guru.crud-kuis.index', compact('kuis', 'totalKuis', 'totalKategori'));
    }

    public function create()
    {
        return view('pages.guru.crud-kuis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|integer',
            'pertanyaan' => 'required|string|max:255',
            'opsi_a' => 'required|string|max:255',
            'opsi_b' => 'required|string|max:255',
            'opsi_c' => 'required|string|max:255',
            'opsi_d' => 'required|string|max:255',
            'jawaban_benar' => 'required|string|max:1',
        ]);

        Kuis::create($request->all());
        return redirect()->route('kuis.index')->with('success', 'Kuis berhasil ditambahkan!');
    }

    public function show($id_kuis)
    {
        $kuis = Kuis::findOrFail($id_kuis);
        return view('pages.guru.crud-kuis.show', compact('kuis'));
    }

    public function edit($id_kuis)
    {
        $kuis = Kuis::findOrFail($id_kuis);
        return view('pages.guru.crud-kuis.edit', compact('kuis'));
    }

    public function update(Request $request, $id_kuis)
    {
        $request->validate([
            'id_kategori' => 'required|integer',
            'pertanyaan' => 'required|string|max:255',
            'opsi_a' => 'required|string|max:255',
            'opsi_b' => 'required|string|max:255',
            'opsi_c' => 'required|string|max:255',
            'opsi_d' => 'required|string|max:255',
            'jawaban_benar' => 'required|string|max:1',
        ]);

        $kuis = Kuis::findOrFail($id_kuis);
        $kuis->update($request->all());
        return redirect()->route('kuis.index')->with('success', 'Kuis berhasil diperbarui!');
    }

    public function destroy($id_kuis)
    {
        $kuis = Kuis::findOrFail($id_kuis);
        $kuis->delete();
        return redirect()->route('kuis.index')->with('success', 'Kuis berhasil dihapus!');
    }
}