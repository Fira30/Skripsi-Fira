<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\Murid;

class FeedbackController extends Controller
{
    public function index()
    {
        // Tampilkan hanya yang belum diisi feedback_guru
        // $feedbacks = Feedback::whereNull('feedback_guru')->get();
        // $feedbacks = Feedback::all();

        $total_feedback_todo = Feedback::whereNull('feedback_guru')->count();
        $total_feedback_done = Feedback::whereNotNull('feedback_guru')->count();

        // Count feedback per topik
        $topik1_count = Feedback::where('id_kategori', 1)->whereNull('feedback_guru')->count();
        $topik2_count = Feedback::where('id_kategori', 2)->whereNull('feedback_guru')->count();
        $topik3_count = Feedback::where('id_kategori', 3)->whereNull('feedback_guru')->count();

        // Set total feedback todo count in session
        session(['session_feedback_todo' => $total_feedback_todo]);

        $feedbacks = Feedback::with('siswa')->whereNull('feedback_guru')->get();
        return view('pages.guru.feedback.index', compact('feedbacks', 'total_feedback_todo', 'total_feedback_done', 'topik1_count', 'topik2_count', 'topik3_count'));
    }

    public function topik($id)
    {
        // Validate topik ID
        if (!in_array($id, [1, 2, 3])) {
            return redirect()->route('feedback.guru.index')->with('error', 'Topik tidak ditemukan.');
        }

        // Get feedback untuk topik tertentu yang belum diisi
        $feedbacks = Feedback::with('siswa')
            ->where('id_kategori', $id)
            ->whereNull('feedback_guru')
            ->get();

        // Count total feedback pending untuk topik ini
        $total_feedback_todo = Feedback::where('id_kategori', $id)->whereNull('feedback_guru')->count();
        
        // Set total feedback todo count in session
        session(['session_feedback_todo' => $total_feedback_todo]);

        // Return view berdasarkan topik
        return view("pages.guru.feedback.topik{$id}.index", compact('feedbacks', 'total_feedback_todo'));
    }

    public function store(Request $request)
    {
        foreach ($request->feedback as $id => $teks) {
            $item = Feedback::find($id);
            if ($item) {
                $item->feedback_guru = $teks;
                $item->feedback_baca = 0; // agar siswa bisa tau ada feedback baru
                $item->save();
            }
        }

        return redirect()->back()->with('success', 'Feedback berhasil disimpan.');
    }
}
