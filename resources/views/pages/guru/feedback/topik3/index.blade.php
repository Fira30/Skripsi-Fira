@extends('layouts.guru')

@section('title', 'Guru | Feedback Siswa - Topik 3')

@section('content')
<!-- Header Section -->
<div class="mb-8">
    <!-- Breadcrumb & Back Button -->
    <div class="mb-6">
        <a href="{{ route('feedback.guru.index') }}" class="inline-flex items-center gap-2 text-purple-600 hover:text-purple-800 font-semibold transition-colors duration-200">
            <i class="fas fa-arrow-left"></i>Kembali ke Menu Feedback
        </a>
    </div>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-4xl font-bold text-[var(--headline)] mb-2">
                <i class="fas fa-flask mr-3 text-purple-600"></i>Feedback Siswa - Topik 3
            </h1>
            <p class="text-gray-600 text-lg">Metode Pemisahan Campuran</p>
            <p class="text-gray-500 text-sm mt-2">Berikan feedback dan bimbingan kepada siswa atas pertanyaan mereka</p>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-4 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Total Feedback Pending</p>
                    <p class="text-2xl font-bold text-[var(--headline)]">{{ $feedbacks->count() }}</p>
                </div>
                <div class="bg-purple-500 bg-opacity-20 p-3 rounded-lg">
                    <i class="fas fa-hourglass-half text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-pink-50 to-pink-100 rounded-lg p-4 border-l-4 border-pink-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Status Penyelesaian</p>
                    <p class="text-2xl font-bold text-[var(--headline)]">{{ session('session_feedback_todo', 0) }} Pending</p>
                </div>
                <div class="bg-pink-500 bg-opacity-20 p-3 rounded-lg">
                    <i class="fas fa-check-circle text-pink-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Message -->
@if (session('success'))
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
        <p class="text-green-700 font-medium"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</p>
    </div>
@endif

<!-- Feedback Forms -->
<div class="space-y-6">
    @forelse ($feedbacks as $item)
        <form action="{{ route('feedback.guru.store') }}" method="POST" class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 hover:shadow-xl transition-shadow duration-300">
            @csrf
            
            <!-- Card Header dengan Info Siswa -->
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 text-white">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-white bg-opacity-20 flex items-center justify-center font-bold text-lg">
                            {{ substr($item->siswa->nama_lengkap, 0, 1) }}
                        </div>
                        <div>
                            <h2 class="text-xl font-bold">{{ $item->siswa->nama_lengkap }}</h2>
                            <p class="text-purple-100 text-sm">SMPN 27 Banjarmasin • Kelas {{ $item->siswa->kelas }}</p>
                            <span class="inline-flex items-center gap-2 mt-2 rounded-full bg-white bg-opacity-20 px-3 py-1 text-xs font-semibold text-purple-100">
                                <i class="fas fa-tag"></i>
                                {{ $item->tipe_aktivitas == 'mengkomunikasikan' ? 'Mengkomunikasikan' : 'Menanya' }}
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-purple-100 text-xs">
                            <i class="fas fa-clock mr-1"></i>{{ $item->datetime }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card Body -->
            <div class="p-6 space-y-4">
                <!-- Pertanyaan -->
                <div class="bg-sky-50 border-l-4 border-sky-500 rounded-lg p-4">
                    <p class="text-sm font-semibold text-sky-700 mb-2">
                        <i class="fas fa-question-circle mr-2"></i>Pertanyaan Siswa
                    </p>
                    <p class="text-gray-700 leading-relaxed">{{ $item->pertanyaan }}</p>
                </div>

                <!-- Jawaban Siswa -->
                <div class="bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-4">
                    <p class="text-sm font-semibold text-yellow-700 mb-2">
                        <i class="fas fa-lightbulb mr-2"></i>Jawaban Siswa
                    </p>
                    <p class="text-gray-700 italic leading-relaxed">{{ $item->jawaban }}</p>
                </div>

                <!-- Feedback Textarea -->
                <div>
                    <label class="block text-sm font-semibold text-[var(--headline)] mb-3">
                        <i class="fas fa-pen-fancy mr-2 text-purple-600"></i>Berikan Feedback Anda
                    </label>
                    <textarea 
                        name="feedback[{{ $item->id_feedback }}]" 
                        rows="4" 
                        class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-opacity-20 transition-all duration-200" 
                        placeholder="Masukkan feedback untuk membantu siswa memahami materi dengan lebih baik..."
                        required></textarea>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end pt-2">
                    <button 
                        type="submit" 
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-500 to-purple-600 hover:shadow-lg text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 transform hover:scale-105">
                        <i class="fas fa-paper-plane"></i>
                        <span>Simpan Feedback</span>
                    </button>
                </div>
            </div>
        </form>
    @empty
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-12 text-center">
            <div class="text-6xl mb-4 opacity-50">
                <i class="fas fa-check-circle text-purple-500"></i>
            </div>
            <h2 class="text-2xl font-bold text-[var(--headline)] mb-2">Semua Feedback Topik 3 Telah Diisi</h2>
            <p class="text-gray-600">Tidak ada pertanyaan siswa yang menunggu feedback untuk topik ini. ✅</p>
        </div>
    @endforelse
</div>

@endsection
