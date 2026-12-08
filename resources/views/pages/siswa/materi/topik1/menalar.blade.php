@extends('layouts.siswa')

@section('title', 'Siswa | Topik 1 | Menalar')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
  
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-xl p-1 sm:p-4 mb-4 text-white flex items-center gap-4">
        <img src="{{ asset('img/logo ayo menalar.png') }}" alt="Logo IPA" 
             class="w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-md bg-white p-1">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Ayo Menalar</h1>
            <p class="text-sm sm:text-base text-green-100 mt-1">Topik: Campuran di Sekitar Kita</p>
        </div>
    </div>

    <!-- Informasi -->
    <div class="bg-white rounded-2xl shadow-lg p-1 mb-4 border-l-4 border-purple-500">
        <div class="flex items-start">
            <div class="bg-purple-100 p-3 rounded-lg mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800 mb-3">💡 Selamat Datang di Bagian Menalar!</h2>
                <p class="text-gray-700 mb-4">
                    Bagian menalar yaitu siswa dapat mulai mengolah atau menganalisis informasi tersebut untuk menemukan solusi atau jawaban.
                <p class="text-gray-700 mb-4">
                    Kamu telah mengisi jawaban pada halaman sebelumnya. Sekarang, saatnya kita melanjutkan ke bagian <span class="font-semibold text-purple-600">menalar</span> untuk mengasah kemampuan berpikir kritismu!
                </p>
            </div>
        </div>
    </div>

    <!-- Petunjuk -->
    <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-2xl shadow-lg p-1 mb-6 border-l-4 border-yellow-400">
        <div class="flex items-start">
            <div class="bg-yellow-100 p-3 rounded-lg mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-xl font-bold text-yellow-800 mb-3">📋 Petunjuk Pengerjaan Tugas</h3>
                <div class="bg-white rounded-lg p-4 border-l-4 border-yellow-400">
                    <div class="flex items-start">
                        <span class="bg-yellow-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-base font-bold mr-3 flex-shrink-0">1</span>
                        <div>
                            <p class="font-bold text-gray-800 mb-1">Baca soal dengan teliti</p>
                            <p class="text-gray-700">Pastikan kamu memahami dengan baik soal yang diberikan. Perhatikan detail pertanyaannya agar kamu tahu apa yang sedang dicari.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Pertanyaan -->
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
        <div class="flex items-center mb-6">
            <div class="bg-indigo-100 p-3 rounded-lg mr-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">📝 Pertanyaan Penalaran</h2>
        </div>

        <form id="questionForm" action="{{ route('menanya.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id_kategori" value="1">
            <input type="hidden" name="next" value="materi.mengkomunikasikan">

            <!-- Pertanyaan (1-5) -->
            @php
            $pertanyaan = [
                'Apa yang dimaksud dengan campuran?',
                'Sebutkan dua contoh campuran yang ada di sekitar kita!',
                'Apa perbedaan antara campuran homogen dan campuran heterogen?',
                'Mengapa udara termasuk campuran?',
                'Bagaimana cara memisahkan campuran gula dan air?'
            ];

            $warna = [
                ['from-purple-50 to-pink-50','border-purple-200','from-purple-500 to-pink-500','text-purple-600'],
                ['from-blue-50 to-cyan-50','border-blue-200','from-blue-500 to-cyan-500','text-blue-600'],
                ['from-green-50 to-emerald-50','border-green-200','from-green-500 to-emerald-500','text-green-600'],
                ['from-orange-50 to-yellow-50','border-orange-200','from-orange-500 to-yellow-500','text-orange-600'],
                ['from-red-50 to-pink-50','border-red-200','from-red-500 to-pink-500','text-red-600'],
            ];
            @endphp

            @foreach($pertanyaan as $i => $soal)
            <div class="mb-6 bg-gradient-to-r {{ $warna[$i][0] }} rounded-xl p-6 border-2 {{ $warna[$i][1] }} hover:shadow-lg transition-all duration-300">
                <div class="flex items-start mb-4">
                    <div class="bg-gradient-to-br {{ $warna[$i][2] }} text-white rounded-full w-10 h-10 flex items-center justify-center font-bold mr-4 text-lg">
                        {{ $i + 1 }}
                    </div>
                    <div class="flex-1">
                        <label class="text-lg font-bold text-gray-800 flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ $warna[$i][3] }} mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ $soal }}</span>
                        </label>
                        <input type="hidden" name="pertanyaan[]" value="{{ $soal }}">
                        <textarea name="jawaban[]" rows="3" placeholder="Tuliskan jawabanmu di sini..." required
                            class="w-full mt-3 px-4 py-3 border-2 {{ $warna[$i][1] }} rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all duration-300 outline-none resize-none"></textarea>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Penutup -->
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl p-4 mb-5 border-l-4 border-indigo-400">
                <div class="flex items-start">
                    <div class="text-3xl mr-4">👥</div>
                    <p class="text-gray-700">
                        <span class="font-bold text-indigo-600">Diskusikan</span> dengan teman-temanmu dan coba temukan jawabannya! 
                        Semakin kita memahami tentang campuran, semakin kita bisa menerapkan pengetahuan ini dalam kehidupan sehari-hari.
                    </p>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit" class="group bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-4 rounded-xl shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-300 flex items-center font-semibold text-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 group-hover:animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    Kirim Jawaban
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('questionForm').addEventListener('submit', function(event) {
    let inputs = document.querySelectorAll('textarea[required]');
    let isValid = true;
    inputs.forEach(input => {
        if (!input.value.trim()) isValid = false;
    });
    if (!isValid) {
        event.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Oops...',
            text: 'Silahkan Isi Semua Kolom Jawaban!'
        });
    }
});
</script>
@endsection


