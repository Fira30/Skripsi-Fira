
@extends('layouts.siswa')

@section('title', 'Siswa | Topik 1 | Mencoba')

@section('content')
<style>
    .word {
        cursor: pointer;
        padding: 0.45rem 0.9rem;
        border-radius: 0.6rem;
        font-weight: 600;
        background-color: #e0f2fe;
        transition: all 0.2s;
    }

    .word:hover {
        background-color: #bae6fd;
        transform: scale(1.05);
    }

    .selected {
        background-color: #bfdbfe;
        border: 2px solid #3b82f6;
    }

    .correct {
        background-color: #dcfce7;
        border-left: 6px solid #22c55e;
    }

    .incorrect {
        background-color: #fee2e2;
        border-left: 6px solid #ef4444;
    }

    .blank {
        min-width: 150px;
        display: inline-block;
        text-align: center;
        padding: 0.25rem 0.5rem;
        border-bottom: 2px dashed #64748b;
        font-weight: 700;
        color: #1e293b;
    }

    .feedback {
        margin-top: 0.75rem;
        font-weight: 700;
        font-size: 0.95rem;
        display: none;
    }

    .feedback.correct-text {
        color: #15803d;
    }

    .feedback.incorrect-text {
        color: #b91c1c;
    }

    .phet-simulation-frame {
        width: 100%;
        height: min(70vh, 640px);
        min-height: 520px;
        border: 0;
    }

    @media (max-width: 640px) {
        .phet-simulation-frame {
            height: 72vh;
            min-height: 420px;
        }
    }
</style>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" data-key="fosil_mencoba">

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-lg p-1 mb-2 text-white flex items-center gap-3">

        <img src="{{ asset('img/logo ayo mencoba.png') }}"
             alt="Logo Ayo Mencoba"
             class="w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-md bg-white p-1">

        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Ayo Mencoba</h1>
            <p class="text-sm sm:text-base text-green-100 mt-1">
                Topik: Campuran di Sekitar Kita
            </p>
        </div>
    </div>

    <!-- Informasi -->
    <div class="bg-white rounded-xl shadow-md p-1 mb-2 border-l-4 border-purple-500">

        <div class="flex items-start gap-4">

            <div class="bg-purple-100 p-3 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5 text-purple-600"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800 mb-2">
                    💡 Selamat Datang di Bagian Mencoba!
                </h2>

                <p class="text-gray-700 text-base mb-0">
                    Bagian mencoba yaitu siswa melakukan percobaan atau praktik langsung.
                </p>
            </div>

        </div>
    </div>

    <!-- Petunjuk -->
    <div class="bg-white rounded-xl shadow-md p-2 mb-2 border-l-4 border-blue-500">

        <h2 class="text-lg font-bold text-gray-800 mb-2">
            📌 Petunjuk Pengerjaan
        </h2>

        <ul class="list-decimal list-inside space-y-1 text-sm text-gray-700">
            <li>Gunakan simulasi PhET untuk mencoba mengubah jumlah zat terlarut dan volume air.</li>
            <li>Amati perubahan warna larutan saat konsentrasinya berubah.</li>
            <li>Amati gambar pada setiap soal.</li>
            <li>Baca pertanyaan dengan cermat.</li>
            <li>Pilih jawaban yang paling tepat.</li>
            <li>Jawab semua soal.</li>
            <li>Tekan tombol <b>"Cek Jawaban"</b> untuk mengetahui hasilnya.</li>
            <li>Jika masih ada jawaban yang salah, coba perbaiki kembali.</li>
            <li>Jika semua jawaban benar, lanjutkan ke kegiatan berikutnya.</li>
        </ul>

    </div>

    <!-- Simulasi PhET -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden mb-3 border border-sky-100">

        <div class="bg-gradient-to-r from-sky-500 to-emerald-500 p-3 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div class="flex-1">
                <h2 class="text-lg font-bold">
                    Simulasi Konsentrasi Larutan
                </h2>

                <p class="text-sm text-sky-50 mt-1">
                    Coba ubah banyaknya zat terlarut dan jumlah air, lalu perhatikan bagaimana larutan menjadi lebih pekat atau lebih encer.
                </p>
            </div>

            <a href="https://phet.colorado.edu/sims/html/concentration/latest/concentration_all.html"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center justify-center bg-white text-sky-700 hover:bg-sky-50 px-4 py-2 rounded-lg font-semibold shadow-sm transition">

                Buka Simulasi

            </a>

        </div>

        <div class="p-2 sm:p-3">

            <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-100 shadow-inner">

                <iframe
                    src="https://phet.colorado.edu/sims/html/concentration/latest/concentration_all.html"
                    title="Simulasi PhET Konsentrasi Larutan"
                    loading="lazy"
                    allow="fullscreen"
                    allowfullscreen
                    referrerpolicy="strict-origin-when-cross-origin"
                    class="phet-simulation-frame">
                </iframe>

            </div>

            <div class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-2 text-sm text-gray-700">

                <div class="bg-sky-50 rounded-lg p-3 border-l-4 border-sky-400">
                    <span class="font-bold text-sky-700">1.</span>
                    Tambahkan zat terlarut ke dalam air.
                </div>

                <div class="bg-emerald-50 rounded-lg p-3 border-l-4 border-emerald-400">
                    <span class="font-bold text-emerald-700">2.</span>
                    Ubah volume air pada wadah.
                </div>

                <div class="bg-amber-50 rounded-lg p-3 border-l-4 border-amber-400">
                    <span class="font-bold text-amber-700">3.</span>
                    Bandingkan warna larutan yang terbentuk.
                </div>

            </div>

        </div>
    </div>

    @php
    $questions = [

        [
            'id' => 2,
            'image' => 'img/air-garam.png',
            'title' => 'Percobaan 2: Mencampurkan Garam dan Air',
            'instruction' => 'Amatilah gambar berikut. Gambar menunjukkan hasil setelah garam dicampurkan ke dalam air dan diaduk.',
            'question' => 'Apa yang terjadi pada garam setelah dicampurkan ke dalam air?',
            'options' => [
                'A' => 'Garam larut di dalam air.',
                'B' => 'Garam mengapung di permukaan air.',
                'C' => 'Garam tetap berada di permukaan air.',
                'D' => 'Air berubah menjadi padat.'
            ],
            'answer' => 'A'
        ],

        [
            'id' => 3,
            'image' => 'img/air-pasir.png',
            'title' => 'Percobaan 3: Mencampurkan Pasir dan Air',
            'instruction' => 'Amatilah gambar berikut. Gambar menunjukkan hasil setelah pasir dicampurkan ke dalam air.',
            'question' => 'Apa yang terjadi pada pasir setelah dicampurkan ke dalam air?',
            'options' => [
                'A' => 'Pasir larut di dalam air.',
                'B' => 'Pasir menguap bersama air.',
                'C' => 'Pasir mengendap di dasar wadah.',
                'D' => 'Air berubah menjadi pasir.'
            ],
            'answer' => 'C'
        ]

    ];
    @endphp

    <!-- Daftar Soal -->
    @foreach($questions as $q)

    <div class="bg-white rounded-xl shadow-md p-4 mb-3">

        <h2 class="text-xl font-bold text-blue-700 mb-3">
            {{ $q['title'] }}
        </h2>

        <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg px-3 py-2 mb-3">

            <p class="text-sm font-semibold text-blue-700">
                🔍 Petunjuk Pengamatan
            </p>

            <p class="text-sm text-gray-700">
                {{ $q['instruction'] }}
            </p>

        </div>

        <img
            src="{{ asset($q['image']) }}"
            alt="{{ $q['title'] }}"
            class="w-64 mx-auto rounded-lg border shadow-sm mb-3">

        <div class="bg-gray-100 rounded-lg px-3 py-2 mb-3">

            <p class="font-semibold text-gray-800">
                Pertanyaan:
            </p>

            <p>{{ $q['question'] }}</p>

        </div>

        @foreach($q['options'] as $k => $v)

        <label class="flex items-start border rounded-lg px-3 py-2 mb-2 cursor-pointer hover:bg-gray-50 transition">

            <input
                type="radio"
                class="answer mt-1 mr-3"
                name="q{{ $q['id'] }}"
                value="{{ $k }}"
                data-answer="{{ $q['answer'] }}">

            <span>
                <b>{{ $k }}.</b> {{ $v }}
            </span>

        </label>

        @endforeach

        <div id="result{{ $q['id'] }}"
             class="font-semibold mt-2">
        </div>

    </div>

    @endforeach

    <!-- Tombol -->
    <div class="flex justify-end gap-3">

        <button
            id="reset"
            type="button"
            class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

            Reset

        </button>

        <button
            id="check"
            type="button"
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

            Cek Jawaban

        </button>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

// Reset Jawaban
function resetAnswers() {

    document.querySelectorAll("input[type=radio]").forEach(item => {
        item.checked = false;
    });

    document.querySelectorAll("[id^='result']").forEach(item => {
        item.innerHTML = "";
        item.className = "font-semibold mt-3";
    });

}

// Tombol Reset
document.getElementById("reset").onclick = resetAnswers;


// Tombol Cek Jawaban
document.getElementById("check").onclick = function() {

    let total = 0;
    let benar = 0;

    document.querySelectorAll("[id^='result']").forEach(item => {
        item.innerHTML = "";
        item.className = "font-semibold mt-3";
    });

    // Memeriksa dua soal yang tersisa
    for (let i = 2; i <= 3; i++) {

        let pilih = document.querySelector(
            "input[name='q" + i + "']:checked"
        );

        if (!pilih) {

            Swal.fire({
                icon: "warning",
                title: "Perhatian",
                text: "Semua soal harus dijawab terlebih dahulu."
            });

            return;

        }

        total++;

        let hasil = document.getElementById("result" + i);

        if (pilih.value == pilih.dataset.answer) {

            hasil.innerHTML = "✅ Jawaban Benar";
            hasil.classList.add("text-green-600");

            benar++;

        } else {

            hasil.innerHTML = "❌ Jawaban Kurang Tepat";
            hasil.classList.add("text-red-600");

        }

    }

    // Jika semua jawaban benar
    if (benar == total) {

        Swal.fire({
            icon: "success",
            title: "Selamat!",
            text: "Hebat! Semua jawaban yang kamu pilih sudah benar."
        }).then(() => {

            resetAnswers();

            window.location.href = "{{ route('materi.menalar') }}";

        });

    } else {

        Swal.fire({
            icon: "error",
            title: "Masih Ada Jawaban yang Salah",
            text: "Perhatikan kembali gambar pada setiap percobaan, kemudian coba lagi."
        });

    }

};

</script>

@endsection
