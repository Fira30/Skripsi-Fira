@extends('layouts.siswa')

@section('title', 'Siswa | Topik 3 | Menalar')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-xl p-1 sm:p-4 mb-4 text-white flex items-center gap-4">
        <img src="{{ asset('img/logo ayo menalar.png') }}" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-md bg-white p-1">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Ayo Menalar</h1>
            <p class="text-sm sm:text-base text-purple-100 mt-1">Topik: Metode Pemisahan Campuran</p>
        </div>
    </div>

    <!-- Informasi -->
    <div class="bg-white rounded-2xl shadow-lg p-1 mb-4 border-l-4 border-purple-500">
        <div class="flex gap-4">
            <div class="bg-purple-100 p-3 rounded-lg h-fit">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" 
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-2">💡 Tahap Menalar</h2>
                <p class="text-gray-700 leading-relaxed">
                    Pada tahap <b>menalar</b>, kamu diajak untuk menganalisis hubungan antara
                    <b>jenis campuran</b> dan <b>metode pemisahan campuran</b> yang tepat.
                </p>
                <p class="text-gray-700 leading-relaxed mt-2">
                    Metode pemisahan campuran dipilih berdasarkan sifat partikel penyusunnya,
                    baik partikel <b>tidak larut</b> (suspensi dan koloid) maupun
                    partikel <b>larut</b> dalam larutan.
                    Bacalah setiap soal dengan cermat dan tentukan metode pemisahan yang paling sesuai.
                </p>
            </div>
        </div>
    </div>

    <!-- Petunjuk -->
    <div class="bg-white rounded-2xl shadow-lg p-1 mb-4 border-l-4 border-indigo-500">
        <div class="flex gap-4">
            <div class="bg-indigo-100 p-3 rounded-lg h-fit">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" 
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-3">📝 Petunjuk Pengerjaan</h2>
                <ul class="space-y-2 text-gray-700 list-disc ml-4">
                    <li>Baca setiap soal dengan teliti.</li>
                    <li>Analisis contoh dan ciri metode pemisahan campuran.</li>
                    <li>Pilih metode pemisahan yang paling tepat.</li>
                    <li>Klik <b>Periksa Jawaban</b> untuk melihat hasil.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Soal -->
    <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-purple-500">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <div class="bg-purple-100 p-3 rounded-lg h-fit">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" 
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            🧠 Soal Penalaran Metode Pemisahan Campuran
        </h2>

        <form id="quizForm" class="space-y-6">

            <div>
                <label class="font-semibold text-gray-700">
                    1. Metode pemisahan yang dilakukan dengan cara menuangkan cairan jernih
                    setelah endapan mengendap di dasar wadah disebut...
                </label>
                <select id="q1" class="w-full p-3 border-2 border-purple-200 rounded-lg">
                    <option value="">-Pilih Jawaban-</option>
                    <option value="Dekantasi">Dekantasi</option>
                    <option value="Penyaringan">Penyaringan</option>
                </select>
            </div>

            <div>
                <label class="font-semibold text-gray-700">
                    2. Metode yang digunakan untuk memisahkan ampas kopi dari air kopi adalah...
                </label>
                <select id="q2" class="w-full p-3 border-2 border-purple-200 rounded-lg">
                    <option value="">-Pilih Jawaban-</option>
                    <option value="Penyaringan">Penyaringan</option>
                    <option value="Distilasi">Distilasi</option>
                </select>
            </div>

            <div>
                <label class="font-semibold text-gray-700">
                    3. Pemisahan komponen darah dan pemerasan air pada mesin cuci
                    menggunakan prinsip...
                </label>
                <select id="q3" class="w-full p-3 border-2 border-purple-200 rounded-lg">
                    <option value="">-Pilih Jawaban-</option>
                    <option value="Sentrifugasi">Sentrifugasi</option>
                    <option value="Kromatografi">Kromatografi</option>
                </select>
            </div>

            <div>
                <label class="font-semibold text-gray-700">
                    4. Metode pemisahan yang memanfaatkan sifat kemagnetan suatu zat adalah...
                </label>
                <select id="q4" class="w-full p-3 border-2 border-purple-200 rounded-lg">
                    <option value="">-Pilih Jawaban-</option>
                    <option value="Magnetis">Magnetis</option>
                    <option value="Evaporasi">Evaporasi</option>
                </select>
            </div>

            <div>
                <label class="font-semibold text-gray-700">
                    5. Pembuatan garam dari air laut dilakukan dengan metode evaporasi karena...
                </label>
                <select id="q5" class="w-full p-3 border-2 border-purple-200 rounded-lg">
                    <option value="">-Pilih Jawaban-</option>
                    <option value="Air menguap dan garam mengkristal">
                        Air menguap dan garam mengkristal
                    </option>
                    <option value="Garam ikut menguap">
                        Garam ikut menguap
                    </option>
                </select>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-4 mt-10">
                <button type="button" onclick="resetForm()"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl shadow">
                    🔄 Reset
                </button>

                <button type="button" onclick="checkAnswers()"
                        class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-3 rounded-xl shadow font-semibold hover:scale-105 transition">
                    ✅ Periksa Jawaban
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function checkAnswers() {
        const answers = {
            q1: "Dekantasi",
            q2: "Penyaringan",
            q3: "Sentrifugasi",
            q4: "Magnetis",
            q5: "Air menguap dan garam mengkristal"
        };

        let correct = true;
        for (const key in answers) {
            if (document.getElementById(key).value !== answers[key]) {
                correct = false;
                break;
            }
        }

        if (correct) {
            Swal.fire({
                icon: 'success',
                title: 'Hebat!',
                text: 'Semua jawaban kamu benar!'
            }).then(() => {
                window.location.href = "{{ route('materi3.mengkomunikasikan') }}";
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Belum Tepat',
                text: 'Coba periksa kembali jawabanmu ya!'
            });
        }
    }

    function resetForm() {
        document.getElementById('quizForm').reset();
    }
</script>
@endsection


