<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kkm;

class KkmController extends Controller
{
    public function index()
    {
        $kkm = Kkm::all();
        $totalKategori = $kkm->count();
        $avgKkm = $kkm->avg('nilai_kkm') ?? 0;
        return view('pages.guru.kkm.index', compact('kkm', 'totalKategori', 'avgKkm'));
    }

    public function update(Request $request)
    {
        foreach ($request->kkm as $id_kkm => $nilai) {
            $item = Kkm::find($id_kkm);
            if ($item) {
                $item->nilai_kkm = $nilai;
                $item->save();
            }
        }

        return redirect()->back()->with('success', 'Nilai KKM berhasil diperbarui.');
    }
}
