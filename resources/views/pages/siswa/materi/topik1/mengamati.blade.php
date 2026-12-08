@extends('layouts.siswa')

@section('title', 'Siswa | Topik 1 | Mengamati')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ answered: null, correct: false, expandedQ: null }">

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-xl p-1 sm:p-4 mb-4 text-white flex items-center gap-4">
        <img src="{{ asset('img/logo ayo mengamati.png') }}" alt="Logo IPA"
             class="w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-md bg-white p-1">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Ayo Mengamati</h1>
            <p class="text-sm sm:text-base text-green-100 mt-1">Topik: Campuran di Sekitar Kita</p>
        </div>
    </div>

    <!-- Informasi -->
    <div class="bg-white rounded-2xl shadow-lg p-1 mb-3 border-l-4 border-purple-500">
        <div class="flex items-start">
            <div class="bg-purple-100 p-3 rounded-lg mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800 mb-3">💡 Selamat Datang di Bagian Mengamati!</h2>
                <p class="text-gray-700 mb-4">
                    Bagian mengamati yaitu siswa melakukan kegiatan mengamati dengan cara melihat, menyimak, mendengar, atau membaca untuk memperoleh informasi awal tentang suatu objek, fenomena, atau masalah.
                </p>
            </div>
        </div>
    </div>

    <!-- Tujuan Pembelajaran -->
    <div class="bg-white rounded-xl shadow-md p-3 mb-3 border-l-4 border-blue-500">
        <div class="flex items-start">
            <div class="bg-blue-100 p-1.5 rounded-lg mr-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-sm font-bold text-gray-800 mb-1.5">🎯 Tujuan Pembelajaran</h2>
                <div class="bg-blue-50 rounded-lg p-2">
                    <p class="text-gray-700 flex items-start text-base">
                        <span class="text-blue-500 mr-1.5 font-bold text-base">✓</span>
                        <span>Peserta didik dapat mengidentifikasi komponen campuran.</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Section -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden mb-3">
        <div class="bg-gradient-to-r from-green-500 to-teal-500 p-2">
            <h2 class="text-sm font-bold text-white flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                Video Pembelajaran
            </h2>
            <p class="text-green-50 text-base mt-0.5">Tonton video berikut untuk memahami campuran di sekitar kita</p>
        </div>

        <div class="p-2 flex flex-col items-center">
            <div class="relative rounded-xl overflow-hidden shadow-lg w-full max-w-2xl mx-auto" style="aspect-ratio: 16 / 9;">
                <video 
                controls 
                class="absolute top-0 left-0 w-full 
                h-full rounded-xl bg-black"
                >
                <source src="{{ asset('video/video 
                campuran di sekitar kita.mp4') }}" type="video/mp4">
                Browser Anda tidak mendukung video.
            </video>
            </div>

            <div class="mt-1.5 flex items-center justify-center text-gray-500 text-xs italic">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Video: Campuran di Sekitar Kita
            </div>
        </div>
    </div>

<!-- Materi Pembelajaran -->
<div class="bg-white rounded-2xl shadow-lg p-4 mb-3">
    
    <!-- Judul -->
    <div class="flex items-center mb-3">
        <div class="bg-purple-100 p-2 rounded-lg mr-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
        </div>
        <h2 class="text-lg font-bold text-gray-800">Materi Pembelajaran</h2>
    </div>

    <!-- Kotak Pertama TANPA Gambar -->
    <div class="mb-3 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-3 border-l-4 border-blue-400">
        <p class="text-gray-700 leading-relaxed text-base">
            Dalam video pembelajaran ini, kita dapat melihat bagaimana 
            <span class="font-semibold text-blue-600">
                campuran sangat dekat dengan kehidupan kita sehari-hari
            </span>. 
            Apa saja contoh campuran yang sering kita jumpai, dan bagaimana campuran tersebut dapat kita pisahkan kembali menjadi zat penyusunnya? 
            Mari kita perhatikan bersama.
        </p>
    </div>

<!-- Kotak Kedua DENGAN Gambar -->
<div class="mb-3 bg-gradient-to-r from-green-50 to-teal-50 rounded-xl p-4 border-l-4 border-green-400 min-h-[200px] flex items-center">

    <div class="flex flex-col md:flex-row items-center gap-6 w-full">

        <!-- Isi Materi -->
        <div class="flex-1">
            <p class="text-gray-700 leading-relaxed text-base">

                <span class="font-bold text-green-700">
                    Sampah rumah tangga
                </span>, 

                misalnya, merupakan campuran dari berbagai benda seperti plastik, kertas, kaleng, dan kaca. 
                Sebelum diolah, sampah ini biasanya dipisahkan berdasarkan jenisnya agar lebih mudah didaur ulang. 

                Contoh lainnya adalah 

                <span class="font-bold text-green-700">
                    udara
                </span> 

                yang kita hirup. Udara merupakan campuran gas, di antaranya nitrogen, oksigen, dan karbon dioksida. 
                Dengan teknologi tertentu, gas-gas dalam udara ini dapat dipisahkan dan dimanfaatkan untuk berbagai keperluan, misalnya oksigen murni untuk medis.

            </p>
        </div>

        <!-- Gambar -->
        <div class="w-full md:w-52 flex flex-col items-center">

            <img 
                src="{{ asset('img/sampah rumah tangga.jpg') }}"
                alt="Sampah Rumah Tangga"
                class="rounded-xl shadow-md w-44 h-44 object-cover"
            >

            <!-- Caption -->
            <p class="mt-2 text-xs text-gray-500 italic text-center">
                Gambar 1. Sampah rumah tangga sebagai contoh campuran.
            </p>

        </div>

    </div>
</div>

<!-- Kotak Ketiga DENGAN Gambar -->
<div class="mb-3 bg-gradient-to-r from-cyan-50 to-blue-50 rounded-xl p-4 border-l-4 border-cyan-400 min-h-[200px] flex items-center">

    <div class="flex flex-col md:flex-row items-center gap-6 w-full">

        <!-- Isi Materi -->
        <div class="flex-1">

            <p class="text-gray-700 leading-relaxed text-base">

                Dalam kehidupan sehari-hari, kita juga sering menjumpai campuran seperti 

                <span class="font-bold text-cyan-700">
                    air laut
                </span>. 

                Air laut adalah campuran air dan garam. Dengan cara penguapan, air bisa dipisahkan sehingga tersisa garam yang bisa digunakan. 

                Begitu juga dengan 

                <span class="font-bold text-cyan-700">
                    larutan gula
                </span>, 

                yang jika dipanaskan, air akan menguap dan gula akan tertinggal.

            </p>
        </div>

        <!-- Gambar -->
        <div class="w-full md:w-52 flex flex-col items-center">

            <img 
                src="{{ asset('img/air laut.jpeg') }}"
                alt="Air Laut"
                class="rounded-xl shadow-md w-44 h-44 object-cover"
            >

            <!-- Caption -->
            <p class="mt-2 text-xs text-gray-500 italic text-center">
                Gambar 2. Air laut merupakan campuran air dan garam.
            </p>

        </div>

    </div>
</div>

<!-- Kotak Keempat DENGAN Gambar -->
<div class="mb-3 bg-gradient-to-r from-orange-50 to-red-50 rounded-xl p-4 border-l-4 border-orange-400 min-h-[200px] flex items-center">

    <div class="flex flex-col md:flex-row items-center gap-6 w-full">

        <!-- Isi Materi -->
        <div class="flex-1">

            <p class="text-gray-700 leading-relaxed text-base">

                Proses pemisahan campuran ini menunjukkan bahwa setiap zat penyusun memiliki 

                <span class="font-bold text-orange-700">
                    sifat fisik tertentu
                </span>, 

                seperti kelarutan, titik didih, atau wujud, yang bisa dimanfaatkan untuk memisahkannya. 

                Oleh karena itu, memahami cara mengenali dan memisahkan campuran sangat penting. 
                Selain memudahkan kita dalam kehidupan sehari-hari, pengetahuan ini juga bermanfaat dalam bidang industri, kesehatan, hingga pelestarian lingkungan.

            </p>
        </div>

        <!-- Gambar -->
        <div class="w-full md:w-52 flex flex-col items-center">

            <img 
                src="{{ asset('img/erlenmeyer 2.jpeg') }}"
                alt="Pemisahan Campuran"
                class="rounded-xl shadow-md w-44 h-44 object-cover"
            >

            <!-- Caption -->
            <p class="mt-2 text-xs text-gray-500 italic text-center">
                Gambar 3. Ilustrasi proses pemisahan campuran.
            </p>

        </div>

    </div>
</div>



    <!-- Kesimpulan DENGAN Gambar -->
    <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-4 border-l-4 border-purple-400 mb-8">
        <div class="flex flex-col md:flex-row items-center gap-4">

            <!-- Isi -->
            <div class="flex-1 flex items-start">
                <div class="bg-purple-100 p-2 rounded-lg mr-4 mt-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <p class="text-gray-700 leading-relaxed flex-1">
                    <span class="font-bold text-purple-600">Kesimpulan:</span> 
                    Campuran tidak hanya sekadar bagian dari kehidupan sehari-hari, tetapi juga merupakan bagian penting yang harus kita pelajari cara pengelolaannya dengan baik.
                </p>
            </div>
        </div>
    </div>

</div>


        <!-- Pertanyaan Verifikasi Pemahaman -->
        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl p-6 border-l-4 border-yellow-400 mb-8">
            <div class="flex items-start mb-6">
                <div class="bg-yellow-100 p-2 rounded-lg mr-4 mt-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-gray-800">❓ Apakah Anda sudah memahami materi?</h3>
                    <p class="text-base text-gray-600 mt-1"><em>Jawab pertanyaan di bawah untuk memastikan Anda menyimak video sampai habis</em></p>
                </div>
            </div>

            <div class="bg-white rounded-lg p-6 border-2 border-yellow-300">
                <p class="font-semibold text-gray-800 mb-4 text-base">Cara memisahkan air laut menjadi air dan garam adalah dengan metode...</p>

                <div class="space-y-3">
                    <button @click="answered = 'A'; correct = false" :class="answered === null ? 'hover:bg-yellow-50' : (answered === 'A' ? 'bg-red-100 border-red-500' : 'opacity-50')" class="w-full text-left p-4 rounded-lg border-2 border-gray-300 transition-all duration-300">
                        <div class="flex items-center">
                            <div :class="answered === 'A' ? 'bg-red-500' : 'bg-gray-300'" class="w-6 h-6 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                <span x-cloak x-show="answered === 'A'">✗</span>
                                <span x-show="answered !== 'A'">A</span>
                            </div>
                            <span class="font-semibold text-gray-700">Penyaringan</span>
                        </div>
                    </button>

                    <button @click="answered = 'B'; correct = true" :class="answered === null ? 'hover:bg-yellow-50' : (answered === 'B' ? 'bg-green-100 border-green-500' : 'opacity-50')" class="w-full text-left p-4 rounded-lg border-2 border-gray-300 transition-all duration-300">
                        <div class="flex items-center">
                            <div :class="answered === 'B' ? 'bg-green-500' : 'bg-gray-300'" class="w-6 h-6 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                <span x-cloak x-show="answered === 'B'">✓</span>
                                <span x-show="answered !== 'B'">B</span>
                            </div>
                            <span class="font-semibold text-gray-700">Evaporasi (Penguapan)</span>
                        </div>
                    </button>

                    <button @click="answered = 'C'; correct = false" :class="answered === null ? 'hover:bg-yellow-50' : (answered === 'C' ? 'bg-red-100 border-red-500' : 'opacity-50')" class="w-full text-left p-4 rounded-lg border-2 border-gray-300 transition-all duration-300">
                        <div class="flex items-center">
                            <div :class="answered === 'C' ? 'bg-red-500' : 'bg-gray-300'" class="w-6 h-6 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                <span x-cloak x-show="answered === 'C'">✗</span>
                                <span x-show="answered !== 'C'">C</span>
                            </div>
                            <span class="font-semibold text-gray-700">Dekantasi</span>
                        </div>
                    </button>
                </div>

                <div x-cloak x-show="answered !== null" class="mt-6 p-4 rounded-lg" :class="correct ? 'bg-green-100 border-l-4 border-green-500' : 'bg-red-100 border-l-4 border-red-500'">
                    <p class="font-semibold" :class="correct ? 'text-green-700' : 'text-red-700'">
                        <span x-show="correct">✓ Jawaban Benar!</span>
                        <span x-show="!correct">✗ Jawaban Salah!</span>
                    </p>
                    <p :class="correct ? 'text-green-800' : 'text-red-800'" class="mt-2 text-base">
                        <span x-show="correct">Sangat baik! Anda sudah memahami bahwa air laut dapat dipisahkan menggunakan metode evaporasi (penguapan), di mana air akan menguap dan meninggalkan garam.</span>
                        <span x-show="!correct">Jawaban yang benar adalah <span class="font-semibold">Evaporasi (Penguapan)</span>. Air laut dipisahkan dengan memanaskannya sehingga air menguap dan meninggalkan garam sebagai residu.</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigasi -->
    <div class="flex justify-between items-center mb-8">
        <a href="{{ route('materi.pendahuluan') }}" class="group flex items-center bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-2 rounded-lg shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 text-base">
            <span class="font-semibold">Materi Sebelumnya</span>
        </a>

        <a href="{{ route('materi.menanya') }}" class="group flex items-center bg-gradient-to-r from-blue-500 to-purple-600 text-white px-4 py-2 rounded-lg shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 text-base">
            <span class="font-semibold mr-2">Materi Selanjutnya</span>
        </a>
    </div>
</div>

<script>
    localStorage.setItem("mengamati", "visited");
</script>
@endsection



