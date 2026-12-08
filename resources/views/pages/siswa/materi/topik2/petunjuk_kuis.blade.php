@extends('layouts.siswa')

@section('title', 'Siswa | Topik 1 | Petunjuk Kuis')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
  
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-xl p-3 sm:p-4 mb-4 text-white flex items-center gap-4">
        <img src="{{ asset('img/logo ayo menalar.png') }}" alt="Logo IPA" 
             class="w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-md bg-white p-1">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Kuis Topik 2</h1>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Petunjuk Kuis -->
        <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-2xl shadow-xl border-2 border-yellow-300 overflow-hidden">
            <div class="bg-gradient-to-r from-yellow-400 to-orange-400 p-6">
                <h2 class="text-2xl font-bold text-white">
                    📋 Petunjuk Kuis
                </h2>
            </div>
            
            <div class="p-6">
                <div class="bg-white rounded-xl p-6 shadow-md border-l-4 border-yellow-500 space-y-3 text-gray-700 font-medium">
                    <p><span class="font-bold">1.</span> Kuis ini terdiri dari <span class="text-yellow-600 font-bold">10 soal</span> pilihan ganda.</p>
                    <p><span class="font-bold">2.</span> Setiap soal bernilai <span class="text-orange-600 font-bold">10 poin</span>.</p>
                    <p><span class="font-bold">3.</span> Waktu pengerjaan <span class="text-red-600 font-bold">10 menit</span>.</p>
                    <p><span class="font-bold">4.</span> Bacalah setiap soal dengan <span class="font-bold">teliti</span>.</p>
                    <p><span class="font-bold">5.</span> Setelah selesai, klik tombol <span class="text-purple-600 font-bold">"Selesai"</span>.</p>
                </div>

                <div class="bg-yellow-100 border-l-4 border-yellow-500 rounded-lg p-4 my-6">
                    <p class="text-yellow-800 text-base">
                        <span class="font-bold">💡 Tips:</span> Pastikan data diri sudah benar sebelum memulai kuis.
                    </p>
                </div>
                
                <a href="{{ route('materi2.mengamati') }}" 
                   class="w-full block text-center bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:scale-105 transition">
                    📚 Pelajari Materi Lagi
                </a>
            </div>
        </div>
        
        <!-- Data Siswa -->
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl shadow-xl border-2 border-blue-300 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6">
                <h2 class="text-2xl font-bold text-white">👤 Data Siswa</h2>
            </div>
            
            <div class="p-6">
                <div class="bg-white rounded-xl shadow-md p-6 space-y-4">
                    <p><span class="font-semibold">NISN:</span> {{ $murid->nisn ?? '-' }}</p>
                    <p><span class="font-semibold">Nama:</span> {{ $murid->nama_lengkap ?? '-' }}</p>
                    <p><span class="font-semibold">Kelas:</span> {{ $murid->kelas ?? '-' }}</p>
                </div>

                <div class="bg-green-100 border-l-4 border-green-500 rounded-lg p-4 my-6">
                    <p class="text-green-800 text-base font-bold">
                        Data sudah benar? Silakan mulai kuis!
                    </p>
                </div>
                
                <!-- TOMBOL TANPA KELAP-KELIP -->
                <a href="{{ route('materi.kuis', ['id' => 2]) }}"
                   class="w-full block text-center bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-6 py-4 rounded-xl font-bold text-lg shadow-lg hover:scale-105 transition">
                     Mulai Kuis Sekarang!
                </a>
            </div>
        </div>
        
    </div>
</div>
@endsection


