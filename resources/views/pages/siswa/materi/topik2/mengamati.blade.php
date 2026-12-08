@extends('layouts.siswa')

@section('title', 'Siswa | Topik 1 | Mengamati')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8"
     x-data="{ answered: null, correct: false, expandedQ: null }">

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-xl p-1 sm:p-4 mb-4 text-white flex items-center gap-4">

        <img src="{{ asset('img/logo ayo mengamati.png') }}"
             alt="Logo IPA"
             class="w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-md bg-white p-1">

        <div>

            <h1 class="text-2xl sm:text-3xl font-bold">
                Ayo Mengamati
            </h1>

            <p class="text-sm sm:text-base text-green-100 mt-1">
                Topik: Pembagian Campuran
            </p>

        </div>
    </div>

    <!-- Informasi -->
    <div class="bg-white rounded-2xl shadow-lg p-1 mb-3 border-l-4 border-purple-500">

        <div class="flex items-start">

            <div class="bg-purple-100 p-3 rounded-lg mr-4">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-6 w-6 text-purple-600"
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

                <h2 class="text-xl font-bold text-gray-800 mb-3">
                    💡 Selamat Datang di Bagian Mengamati!
                </h2>

                <p class="text-gray-700 mb-4">

                    Bagian mengamati yaitu siswa melakukan kegiatan mengamati
                    dengan cara melihat, menyimak, mendengar, atau membaca
                    untuk memperoleh informasi awal tentang suatu objek,
                    fenomena, atau masalah.

                </p>

            </div>

        </div>
    </div>

    <!-- Tujuan Pembelajaran -->
    <div class="bg-white rounded-xl shadow-md p-3 mb-3 border-l-4 border-blue-500">

        <div class="flex items-start">

            <div class="bg-blue-100 p-1.5 rounded-lg mr-2">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-4 w-4 text-blue-600"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />

                </svg>

            </div>

            <div class="flex-1">

                <h2 class="text-base font-bold text-gray-800 mb-1.5">
                    🎯 Tujuan Pembelajaran
                </h2>

                <div class="bg-blue-50 rounded-lg p-2">

                    <p class="text-gray-700 flex items-start text-base">

                        <span class="text-blue-500 mr-1.5 font-bold text-base">
                            ✓
                        </span>

                        <span>
                            Siswa dapat mengamati dan mengenali berbagai jenis campuran.
                        </span>

                    </p>

                </div>

            </div>

        </div>
    </div>

    <!-- Video Section -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden mb-3">

        <div class="bg-gradient-to-r from-green-500 to-teal-500 p-2">

            <h2 class="text-base font-bold text-white flex items-center">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5 mr-1.5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />

                </svg>

                Video Pembelajaran
            </h2>

            <p class="text-green-50 text-xs mt-0.5">
                Tonton video berikut untuk memahami pembagian campuran
            </p>

        </div>

        <div class="p-2 flex flex-col items-center">

            <div class="relative rounded-xl overflow-hidden shadow-lg w-full max-w-2xl mx-auto"
                 style="aspect-ratio: 16 / 9;">

                <video controls
                       class="absolute top-0 left-0 w-full h-full rounded-xl bg-black">

                    <source src="{{ asset('video/video pembagian campuran.mp4') }}"
                            type="video/mp4">

                    Browser Anda tidak mendukung video.

                </video>

            </div>

            <!-- Caption Video -->
            <div class="mt-1.5 flex items-center justify-center text-gray-500 text-xs italic">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-3 w-3 mr-0.5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />

                </svg>

                Video 2. Penjelasan pembagian campuran menjadi homogen dan heterogen.

            </div>

        </div>
    </div>

    <!-- Materi Pembelajaran -->
    <div class="bg-white rounded-2xl shadow-lg p-4 mb-3">

        <!-- Judul -->
        <div class="flex items-center mb-3">

            <div class="bg-purple-100 p-2 rounded-lg mr-2">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5 text-purple-600"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />

                </svg>

            </div>

            <h2 class="text-lg font-bold text-gray-800">
                Materi Pembelajaran
            </h2>

        </div>

        <!-- Materi Pertama -->
        <div class="mb-3 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-3 border-l-4 border-blue-400">

            <p class="text-gray-700 leading-relaxed text-base">

                Dalam video pembelajaran ini, kita akan mempelajari bagaimana

                <span class="font-bold text-blue-700">
                    campuran dibedakan menjadi dua kelompok utama
                </span>,

                yaitu campuran homogen dan campuran heterogen.
                Kedua jenis campuran ini sangat mudah kita temukan dalam
                kehidupan sehari-hari, dan masing-masing memiliki ciri khas
                yang membedakannya. Mari kita pahami bersama bagaimana
                perbedaan tersebut dapat kita amati.

            </p>

        </div>

        <!-- Materi Kedua -->
        <div class="mb-3 bg-gradient-to-r from-green-50 to-teal-50 rounded-xl p-4 border-l-4 border-green-400 min-h-[200px] flex items-center">

            <div class="flex flex-col md:flex-row items-center gap-6 w-full">

                <!-- Isi Materi -->
                <div class="flex-1">

                    <p class="text-gray-700 leading-relaxed text-base">

                        <span class="font-bold text-green-700">
                            Campuran homogen
                        </span>

                        adalah campuran yang

                        <span class="font-semibold text-green-600">
                            zat-zat penyusunnya tercampur rata
                        </span>

                        sehingga tidak dapat dibedakan dengan mata.
                        Contohnya adalah

                        <span class="font-semibold text-green-600">
                            larutan gula
                        </span>,

                        di mana gula larut sempurna dalam air.

                        Begitu pula udara yang merupakan campuran homogen
                        dari beberapa gas seperti nitrogen dan oksigen.

                        Sebaliknya,

                        <span class="font-bold text-green-700">
                            campuran heterogen
                        </span>

                        memiliki zat penyusun yang

                        <span class="font-semibold text-green-600">
                            masih dapat dibedakan
                        </span>,

                        misalnya campuran pasir dan air.

                    </p>

                </div>

                <!-- Gambar -->
                <div class="w-full md:w-52 flex flex-col items-center">

                    <img src="{{ asset('img/air gula.jpg') }}"
                         alt="Larutan Gula"
                         class="rounded-xl shadow-md w-44 h-44 object-cover">

                    <!-- Caption -->
                    <p class="mt-2 text-xs text-gray-500 italic text-center">
                        Gambar 1. Larutan gula merupakan contoh campuran homogen.
                    </p>

                </div>

            </div>
        </div>

        <!-- Materi Ketiga -->
        <div class="mb-3 bg-gradient-to-r from-cyan-50 to-blue-50 rounded-xl p-4 border-l-4 border-cyan-400 min-h-[200px] flex items-center">

            <div class="flex flex-col md:flex-row items-center gap-6 w-full">

                <!-- Isi Materi -->
                <div class="flex-1">

                    <p class="text-gray-700 leading-relaxed text-base">

                        Dalam materi ini kita juga mengenal

                        <span class="font-bold text-cyan-700">
                            tiga bentuk campuran
                        </span>,

                        yaitu larutan, suspensi, dan koloid.

                        <span class="font-semibold text-cyan-600">
                            Larutan
                        </span>

                        termasuk campuran homogen, seperti air laut atau air gula,
                        karena zat terlarut menyatu sempurna dengan pelarut.

                        Sementara itu,

                        <span class="font-semibold text-cyan-600">
                            suspensi
                        </span>

                        adalah campuran heterogen seperti campuran pasir dan air,
                        yang jika didiamkan akan membentuk endapan.

                    </p>

                </div>

                <!-- Gambar -->
                <div class="w-full md:w-52 flex flex-col items-center">

                    <img src="{{ asset('img/air laut.jpeg') }}"
                         alt="Air Laut"
                         class="rounded-xl shadow-md w-44 h-44 object-cover">

                    <!-- Caption -->
                    <p class="mt-2 text-xs text-gray-500 italic text-center">
                        Gambar 2. Air laut merupakan contoh larutan dalam kehidupan sehari-hari.
                    </p>

                </div>

            </div>
        </div>

        <!-- Materi Keempat -->
        <div class="mb-3 bg-gradient-to-r from-orange-50 to-red-50 rounded-xl p-4 border-l-4 border-orange-400 min-h-[200px] flex items-center">

            <div class="flex flex-col md:flex-row items-center gap-6 w-full">

                <!-- Isi Materi -->
                <div class="flex-1">

                    <p class="text-gray-700 leading-relaxed text-base">

                        Jenis campuran lainnya adalah

                        <span class="font-bold text-orange-700">
                            koloid
                        </span>,

                        yaitu campuran yang berada di antara larutan dan suspensi.

                        Contoh koloid adalah susu dan tinta.
                        Partikel koloid tidak sehalus larutan,
                        namun tidak mudah mengendap seperti suspensi.

                        Pemahaman tentang sifat-sifat ini membantu kita mengenali
                        bagaimana campuran terbentuk dan bagaimana cara
                        memisahkannya berdasarkan ukuran partikel dan sifat fisiknya.

                    </p>

                </div>

                <!-- Gambar -->
                <div class="w-full md:w-52 flex flex-col items-center">

                    <img src="{{ asset('img/susu.jpg') }}"
                         alt="Susu"
                         class="rounded-xl shadow-md w-44 h-44 object-cover">

                    <!-- Caption -->
                    <p class="mt-2 text-xs text-gray-500 italic text-center">
                        Gambar 3. Susu merupakan contoh campuran jenis koloid.
                    </p>

                </div>

            </div>
        </div>

        <!-- Kesimpulan -->
        <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-4 border-l-4 border-purple-400 mb-8">

            <div class="flex flex-col md:flex-row items-center gap-4">

                <div class="flex-1 flex items-start">

                    <div class="bg-purple-100 p-2 rounded-lg mr-4 mt-1">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5 text-purple-600"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M5 13l4 4L19 7" />

                        </svg>

                    </div>

                    <p class="text-gray-700 leading-relaxed flex-1">

                        <span class="font-bold text-purple-600">
                            Kesimpulan:
                        </span>

                        Pembagian campuran menjadi homogen dan heterogen
                        membantu kita memahami bagaimana zat-zat tercampur.

                        Dengan mengenali bentuk campuran seperti larutan,
                        suspensi, dan koloid, kita dapat memahami ciri-ciri
                        serta cara memisahkan campuran tersebut dalam
                        kehidupan sehari-hari.

                    </p>

                </div>

            </div>
        </div>

    </div>

    <!-- Pertanyaan -->
    <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl p-6 border-l-4 border-yellow-400 mb-8">

        <div class="flex items-start mb-6">

            <div class="bg-yellow-100 p-2 rounded-lg mr-4 mt-1">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5 text-yellow-600"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />

                </svg>

            </div>

            <div class="flex-1">

                <h3 class="text-lg font-bold text-gray-800">
                    ❓ Apakah Anda sudah memahami materi?
                </h3>

                <p class="text-sm text-gray-600 mt-1">
                    <em>
                        Jawab pertanyaan di bawah untuk memastikan Anda
                        menyimak video sampai habis
                    </em>
                </p>

            </div>

        </div>

        <div class="bg-white rounded-lg p-6 border-2 border-yellow-300">

            <p class="font-semibold text-gray-800 mb-4 text-base">
                Susu merupakan contoh dari jenis campuran...
            </p>

            <div class="space-y-3">

                <!-- A -->
                <button type="button"
                        @click="answered = 'A'; correct = false"
                        :class="answered === null
                            ? 'hover:bg-yellow-50'
                            : (answered === 'A'
                                ? 'bg-red-100 border-red-500'
                                : 'opacity-50')"
                        class="w-full text-left p-4 rounded-lg border-2 border-gray-300 transition-all duration-300">

                    <div class="flex items-center">

                        <div :class="answered === 'A'
                            ? 'bg-red-500'
                            : 'bg-gray-300'"
                            class="w-6 h-6 rounded-full flex items-center justify-center text-white font-bold mr-3">

                            <span x-cloak x-show="answered === 'A'">✗</span>
                            <span x-show="answered !== 'A'">A</span>

                        </div>

                        <span class="font-semibold text-gray-700">
                            Larutan
                        </span>

                    </div>
                </button>

                <!-- B -->
                <button type="button"
                        @click="answered = 'B'; correct = false"
                        :class="answered === null
                            ? 'hover:bg-yellow-50'
                            : (answered === 'B'
                                ? 'bg-red-100 border-red-500'
                                : 'opacity-50')"
                        class="w-full text-left p-4 rounded-lg border-2 border-gray-300 transition-all duration-300">

                    <div class="flex items-center">

                        <div :class="answered === 'B'
                            ? 'bg-red-500'
                            : 'bg-gray-300'"
                            class="w-6 h-6 rounded-full flex items-center justify-center text-white font-bold mr-3">

                            <span x-cloak x-show="answered === 'B'">✗</span>
                            <span x-show="answered !== 'B'">B</span>

                        </div>

                        <span class="font-semibold text-gray-700">
                            Suspensi
                        </span>

                    </div>
                </button>

                <!-- C -->
                <button type="button"
                        @click="answered = 'C'; correct = true"
                        :class="answered === null
                            ? 'hover:bg-yellow-50'
                            : (answered === 'C'
                                ? 'bg-green-100 border-green-500'
                                : 'opacity-50')"
                        class="w-full text-left p-4 rounded-lg border-2 border-gray-300 transition-all duration-300">

                    <div class="flex items-center">

                        <div :class="answered === 'C'
                            ? 'bg-green-500'
                            : 'bg-gray-300'"
                            class="w-6 h-6 rounded-full flex items-center justify-center text-white font-bold mr-3">

                            <span x-cloak x-show="answered === 'C'">✓</span>
                            <span x-show="answered !== 'C'">C</span>

                        </div>

                        <span class="font-semibold text-gray-700">
                            Koloid
                        </span>

                    </div>
                </button>

            </div>

            <!-- Hasil -->
            <div x-cloak
                 x-show="answered !== null"
                 x-transition
                 class="mt-6 p-4 rounded-lg"
                 :class="correct
                    ? 'bg-green-100 border-l-4 border-green-500'
                    : 'bg-red-100 border-l-4 border-red-500'">

                <p class="font-semibold"
                   :class="correct
                        ? 'text-green-700'
                        : 'text-red-700'">

                    <span x-show="correct">
                        ✓ Jawaban Benar!
                    </span>

                    <span x-show="!correct">
                        ✗ Jawaban Salah!
                    </span>

                </p>

                <p class="mt-2 text-sm"
                   :class="correct
                        ? 'text-green-800'
                        : 'text-red-800'">

                    <span x-show="correct">
                        Sangat baik! Susu merupakan contoh koloid yang berada
                        di antara larutan dan suspensi. Partikel koloid dalam
                        susu tidak sehalus larutan, namun tidak mudah mengendap
                        seperti suspensi.
                    </span>

                    <span x-show="!correct">
                        Jawaban yang benar adalah
                        <span class="font-semibold">Koloid</span>.
                        Susu adalah koloid yang berada di antara larutan dan
                        suspensi karena partikelnya tidak sehalus larutan tapi
                        tidak mudah mengendap.
                    </span>

                </p>

            </div>

        </div>
    </div>

    <!-- Navigasi -->
    <div class="flex justify-between items-center mb-8">

        <a href="{{ route('materi2.menanya') }}"
           class="group flex items-center bg-gradient-to-r from-blue-500 to-purple-600 text-white px-4 py-2 rounded-lg shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm">

            <span class="font-semibold mr-2">
                Materi Selanjutnya
            </span>

        </a>

    </div>

</div>

<script>
    localStorage.setItem("mengamati", "visited");
</script>

@endsection