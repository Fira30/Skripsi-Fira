@extends('layouts.guru')

@section('title', 'Guru | Dashboard')

@section('content')
<!-- Header Section dengan Greeting -->
<div class="bg-gradient-to-r from-[var(--headline)] to-blue-600 rounded-2xl p-8 mb-8 text-white shadow-lg">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-blue-100 text-sm font-semibold mb-1">Selamat Datang Kembali 👋</p>
            <h1 class="text-4xl font-bold mb-2">{{ $guru?->nama_lengkap ?? 'Guru' }}</h1>
            <p class="text-blue-100">Kelola kelas dan pantau perkembangan siswa dengan mudah</p>
        </div>
        <div class="hidden md:block text-6xl">📚</div>
    </div>
</div>

<!-- Statistik Cards dengan Icon dan Gradient -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Card Kelas -->
    <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border-t-4 border-[var(--button)]">
        <div class="bg-gradient-to-br from-cyan-50 to-cyan-100 p-6">
            <div class="flex items-center justify-between mb-4">
                
                <!-- Logo Box -->
                <div class="w-12 h-12 rounded-xl bg-[var(--button)] flex items-center justify-center shadow-md">
                    <i class="fas fa-chalkboard text-white text-xl"></i>
                </div>

                <span class="text-xs font-semibold text-cyan-600 bg-cyan-200 bg-opacity-50 px-3 py-1 rounded-full">
                    Aktif
                </span>
            </div>

            <h3 class="text-3xl font-bold text-[var(--headline)] mb-2">
                {{ $jumlah_kelas }}
            </h3>
            <p class="text-gray-600 text-sm font-medium">
                Kelas yang Dikelola
            </p>

            <div class="mt-4 h-1 bg-gradient-to-r from-[var(--button)] to-transparent rounded"></div>
        </div>
    </div>

    <!-- Card Siswa -->
    <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border-t-4 border-[var(--secondary)]">
        <div class="bg-gradient-to-br from-red-50 to-red-100 p-6">
            <div class="flex items-center justify-between mb-4">
                
                <!-- Logo Box -->
                <div class="w-12 h-12 rounded-xl bg-[var(--secondary)] flex items-center justify-center shadow-md">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>

                <span class="text-xs font-semibold text-red-600 bg-red-200 bg-opacity-50 px-3 py-1 rounded-full">
                    Total
                </span>
            </div>

            <h3 class="text-3xl font-bold text-[var(--headline)] mb-2">
                {{ $jumlah_murid }}
            </h3>
            <p class="text-gray-600 text-sm font-medium">
                Siswa Terdaftar
            </p>

            <div class="mt-4 h-1 bg-gradient-to-r from-[var(--secondary)] to-transparent rounded"></div>
        </div>
    </div>

    <!-- Card Keaktifan -->
    <!-- <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border-t-4 border-[var(--tertiary)]">
        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-[var(--tertiary)] bg-opacity-30 rounded-lg p-3">
                    <i class="fas fa-chart-pie text-yellow-600 text-2xl"></i>
                </div>
                <span class="text-xs font-semibold text-yellow-600 bg-yellow-200 bg-opacity-50 px-3 py-1 rounded-full">Performa</span>
            </div>
            <h3 class="text-3xl font-bold text-[var(--headline)] mb-2">{{ $rata_keaktifan }}%</h3>
            <p class="text-gray-600 text-sm font-medium">Rata-rata Keaktifan</p> -->
            <!-- Progress Bar -->
            <!-- <div class="mt-4 h-2 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full transition-all duration-500" style="width: {{ $rata_keaktifan }}%"></div>
            </div>
        </div>
    </div>
</div> -->
@endsection