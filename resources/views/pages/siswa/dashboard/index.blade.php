@extends('layouts.siswa')

@section('title', 'Siswa | Dashboard')

@section('content')
<div class="min-h-screen w-full bg-gradient-to-br from-[#EBF3FF] via-[#E8F7FF] to-[#F3F4FF] flex items-center justify-center px-4 sm:px-6 lg:px-8">

    <div class="w-full max-w-4xl">
        <!-- Header Section -->
        <div class="bg-white/40 backdrop-blur-xl rounded-2xl shadow-lg px-6 py-5 flex flex-col md:flex-row items-center justify-between gap-5">

            <!-- Bagian Teks -->
            <div class="flex-1 text-center md:text-left">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">
                    Halo, {{ $murid->nama_lengkap ?? 'Siswa Hebat' }}! 👋
                </h1>

                <p class="text-sm md:text-base text-gray-700 leading-relaxed">
                    Selamat datang di 
                    <span class="font-semibold text-blue-600">
                        Media Pembelajaran Interaktif
                    </span>
                    dengan materi 
                    <span class="font-semibold text-purple-600">
                        Pembagian Campuran di Sekitar Kita
                    </span>.
                </p>
            </div>

            <!-- Bagian Gambar -->
            <div class="flex justify-center">
                <img src="{{ asset('img/ilustrasi sains.jpg') }}" 
                     alt="Ilustrasi Sains"
                     class="w-28 h-28 md:w-36 md:h-36 object-cover rounded-xl shadow-lg border-4 border-white">
            </div>

        </div>
    </div>

</div>
@endsection