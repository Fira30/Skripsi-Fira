@extends('layouts.siswa')

@section('title', 'Siswa | Topik 3 | Hasil KUIS')

@section('content')
<div class="p-6 max-w-4xl mx-auto bg-white rounded-lg shadow-lg">
    <h1 class="text-3xl font-bold mb-4">Hasil Kuis 3</h1>
    <p class="text-lg mb-2"><strong>Nama Lengkap:</strong> {{ $murid->nama_lengkap }}</p>
    <p class="text-lg mb-2"><strong>Kelas:</strong> {{ $murid->kelas }}</p>
    <p class="text-lg mb-2"><strong>Sekolah:</strong> SMPN 27 Banjarmasin</p>
    <p class="text-lg mb-2"><strong>Nilai:</strong> {{ $skor }}</p>
    <p class="text-lg mb-2"><strong>KKM:</strong> {{ $kkm }}</p>
    <p class="text-lg mb-4">
        {{ $canProceed ? 'Selamat! Anda dapat melanjutkan ke materi berikutnya.' : 'Maaf, nilai Anda belum memenuhi KKM. Silakan pelajari kembali materi ini.' }}
    </p>

    <div class="flex justify-between">
        <a href="{{ route('materi3.mengamati') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Kembali ke Materi
        </a>
        <a href="{{ $canProceed ? route('evaluasi.index') : '#' }}"
           class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 {{ !$canProceed ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}">
            Kerjakan Tes Evaluasi
            @unless($canProceed)
                <i class="fas fa-lock ml-2"></i>
            @endunless
        </a>
        <a href="{{ route('dashboard.siswa') }}" class="bg-pink-500 text-white px-4 py-2 rounded hover:bg-pink-600">Kembali ke Dashboard</a>
    </div>
</div>
@endsection

