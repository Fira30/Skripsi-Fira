@extends('layouts.siswa')

@section('title', 'Siswa | Pendahuluan')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-lg p-4 sm:p-5 mb-2 text-white flex items-center gap-3">

        <div class="bg-white p-2 rounded-full shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
            </svg>
        </div>

        <div>
            <h1 class="text-xl sm:text-2xl font-bold">
                Pendahuluan
            </h1>

            <p class="text-xs sm:text-sm text-blue-100 mt-1">
                Ciptakan Fondasi Pengetahuan Tentang Campuran
            </p>
        </div>
    </div>

    <!-- Gambar Ilustrasi Campuran -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden mb-2">

        <div class="p-4 flex flex-col items-center">

            <img 
                src="/img/erlenmeyer.jpg" 
                alt="Ilustrasi Campuran" 
                class="rounded-lg shadow-md max-w-[250px] w-full"
            >

            <!-- Caption -->
            <p class="mt-3 text-xs sm:text-sm text-gray-500 italic text-center">
                Gambar 1. Ilustrasi berbagai campuran dalam kehidupan sehari-hari.
            </p>

        </div>
    </div>

    <!-- Materi Pembelajaran -->

    <!-- Paragraf 1 -->
    <div class="mb-3 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-4 border-l-4 border-blue-400">

        <p class="text-sm sm:text-base text-gray-700 leading-relaxed">

            <span class="font-bold text-blue-700">
                Campuran
            </span> 
            
            merupakan bagian yang sangat dekat dengan kehidupan sehari-hari. 
            Tanpa disadari, manusia selalu berinteraksi dengan berbagai jenis campuran, baik dalam bentuk 
            
            <span class="font-semibold text-blue-600">
                udara yang dihirup, makanan dan minuman yang dikonsumsi, maupun benda-benda di lingkungan sekitar
            </span>. 

            Campuran tersusun atas dua atau lebih zat yang bergabung tanpa membentuk zat baru, sehingga masing-masing zat penyusunnya masih mempertahankan sifat aslinya. 

            Oleh karena itu, memahami konsep campuran menjadi penting agar kita dapat mengenali, memanfaatkan, dan mengelola berbagai zat yang ada di sekitar kita.

        </p>
    </div>

    <!-- Paragraf 2 -->
    <div class="mb-3 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl p-4 border-l-4 border-purple-400">

        <p class="text-sm sm:text-base text-gray-700 leading-relaxed">

            Setelah memahami pengertian campuran, langkah selanjutnya adalah mengetahui bagaimana campuran tersebut diklasifikasikan. 

            Campuran dibedakan menjadi dua jenis utama, yaitu 
            
            <span class="font-bold text-purple-700">
                campuran homogen
            </span> 
            
            dan 
            
            <span class="font-bold text-purple-700">
                campuran heterogen
            </span>. 

            Perbedaan ini didasarkan pada penyebaran zat penyusunnya, apakah merata atau tidak. 

            Selain itu, terdapat pula bentuk-bentuk campuran seperti 
            
            <span class="font-bold text-purple-700">
                larutan
            </span>, 
            
            <span class="font-bold text-purple-700">
                suspensi
            </span>, 
            
            dan 
            
            <span class="font-bold text-purple-700">
                koloid
            </span> 
            
            yang memiliki karakteristik masing-masing. 

            Pengelompokan ini membantu kita dalam memahami sifat campuran secara lebih mendalam.

        </p>
    </div>

    <!-- Paragraf 3 -->
    <div class="mb-3 bg-gradient-to-r from-green-50 to-teal-50 rounded-xl p-4 border-l-4 border-green-400">

        <p class="text-sm sm:text-base text-gray-700 leading-relaxed">

            Pemahaman terhadap jenis dan sifat campuran sangat berkaitan dengan cara pemisahannya. 
            Dalam kehidupan sehari-hari maupun dalam kegiatan industri, sering kali diperlukan 
            
            <span class="font-bold text-green-700">
                pemisahan campuran
            </span> 
            
            untuk mendapatkan zat tertentu atau menghilangkan zat yang tidak diinginkan. 

            Proses pemisahan ini tidak mengubah zat secara kimia, melainkan 
            
            <span class="font-semibold text-green-600">
                memanfaatkan perbedaan sifat fisik dari masing-masing komponen penyusun campuran
            </span>. 

            Oleh karena itu, pengetahuan tentang sifat-sifat zat menjadi dasar dalam menentukan metode pemisahan yang tepat.

        </p>
    </div>

    <!-- Paragraf 4 -->
    <div class="bg-gradient-to-r from-orange-50 to-red-50 rounded-xl p-4 border-l-4 border-orange-400 mb-3">

        <p class="text-sm sm:text-base text-gray-700 leading-relaxed">

            Berbagai 
            
            <span class="font-bold text-orange-700">
                metode pemisahan campuran
            </span> 
            
            telah dikembangkan, mulai dari cara sederhana seperti 
            
            <span class="font-semibold text-orange-600">
                penyaringan dan pengayakan
            </span> 
            
            hingga metode yang lebih kompleks seperti 
            
            <span class="font-semibold text-orange-600">
                distilasi dan kromatografi
            </span>. 

            Setiap metode memiliki prinsip kerja yang berbeda, tergantung pada jenis campuran yang akan dipisahkan. 

            Dengan memahami konsep campuran, klasifikasinya, serta metode pemisahannya, diharapkan kita dapat lebih bijak dalam memanfaatkan sumber daya yang ada serta mampu menerapkan ilmu tersebut dalam kehidupan sehari-hari.

        </p>
    </div>

    <!-- Tombol Materi Selanjutnya -->
    <div class="flex justify-center mb-8">

        <a 
            href="{{ route('materi.mengamati') }}" 
            class="flex items-center bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2.5 rounded-lg shadow-md hover:shadow-lg hover:from-blue-700 hover:to-purple-700 transition transform hover:scale-105 text-sm font-semibold"
        >
            Materi Selanjutnya

            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 16.707a1 1 0 010-1.414L10.586 12 7.293 8.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
            </svg>

        </a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        Swal.fire({
            title: 'Selamat Datang! 👋',
            html: '<p style="color: #4F46E5; font-size:14px;">Harap amati pendahuluan ini dengan baik untuk memahami konsep dasar campuran.</p>',
            icon: 'info',
            iconColor: '#4F46E5',
            timer: 5000,
            showConfirmButton: false,
            background: '#F8FAFC',
            timerProgressBar: true
        });

    });

    localStorage.setItem("pendahuluan", "visited");
</script>
@endsection