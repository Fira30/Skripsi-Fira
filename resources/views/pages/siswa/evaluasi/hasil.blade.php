@extends('layouts.siswa')

@section('title', 'Siswa | Hasil Evaluasi')

@section('content')
<div class="p-6 max-w-4xl mx-auto bg-white rounded-lg shadow-lg">
    <h1 class="text-3xl font-bold mb-4">Hasil Evaluasi</h1>
    <p class="text-lg mb-2"><strong>Nama Lengkap:</strong> {{ $murid->nama_lengkap }}</p>
    <p class="text-lg mb-2"><strong>Kelas:</strong> {{ $murid->kelas }}</p>
    <p class="text-lg mb-2"><strong>Sekolah:</strong> SMPN 27 Banjarmasin</p>
    <p class="text-lg mb-2"><strong>Nilai:</strong> {{ $skor }}</p>
    <p class="text-lg mb-2"><strong>KKM:</strong> {{ $kkm }}</p>
    <p class="text-lg mb-4">
        {{ $canProceed ? 'Selamat! Anda sudah cukup memahami materi ini!!.' : 'Maaf, nilai Anda belum memenuhi KKM. Silakan pelajari kembali materi.' }}
    </p>

    <div class="flex justify-between">
        <a href="{{ route('dashboard.siswa') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
