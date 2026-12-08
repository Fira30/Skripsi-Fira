@extends('layouts.guru')

@section('title', 'Guru | Nilai Siswa')

@section('content')
<!-- Header Section -->
<div class="mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[var(--headline)] mb-2">
                <i class="fas fa-chart-bar mr-3 text-[var(--button)]"></i>Nilai Siswa
            </h1>
            <p class="text-sm sm:text-base text-gray-600">Pantau dan analisis nilai kuis semua siswa</p>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Total Data Nilai</p>
                    <p class="text-2xl font-bold text-[var(--headline)]">{{ $totalNilai ?? 0 }}</p>
                </div>
                <div class="bg-blue-500 bg-opacity-20 p-3 rounded-lg">
                    <i class="fas fa-list text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Rata-rata Skor</p>
                    <p class="text-2xl font-bold text-[var(--headline)]">{{ number_format($averageScore ?? 0, 2) }}</p>
                </div>
                <div class="bg-green-500 bg-opacity-20 p-3 rounded-lg">
                    <i class="fas fa-calculator text-green-600 text-xl"></i>
                </div>
            </div>
        </div> -->

        <!-- <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-4 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Total Kategori</p>
                    <p class="text-2xl font-bold text-[var(--headline)]">{{ count($groupedByKategori) }}</p>
                </div>
                <div class="bg-purple-500 bg-opacity-20 p-3 rounded-lg">
                    <i class="fas fa-list-ul text-purple-600 text-xl"></i>
                </div>
            </div>
        </div> -->
    </div>
</div>

<!-- Tabel untuk Menampilkan Data -->
@forelse ($groupedByKategori as $group)
<div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 mb-8">
    <!-- Table Header dengan Kategori -->
    <div class="bg-gradient-to-r from-[var(--headline)] to-blue-600 p-6 text-white">
        <h2 class="text-xl font-bold">{{ $group['nama_kategori'] }}</h2>
        <p class="text-blue-100 text-sm mt-1">Nilai siswa - {{ $group['items']->count() }} data</p>
    </div>

    <!-- Table Responsive -->
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead>
                <tr class="bg-gray-100 border-b-2 border-gray-300">
                    <th class="px-6 py-4 text-left text-sm font-semibold text-[var(--headline)]">No</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-[var(--headline)]">NISN</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-[var(--headline)]">Nama Siswa</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-[var(--headline)]">Skor</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-[var(--headline)]">Tanggal</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-[var(--headline)]">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($group['items'] as $i => $item)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 text-sm text-gray-600 font-medium">{{ $i + 1 }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">{{ $item->nisn }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-[var(--headline)]">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--button)] to-cyan-500 flex items-center justify-center text-white font-bold mr-3">
                                    {{ substr($item->siswa->nama_lengkap ?? 'N', 0, 1) }}
                                </div>
                                {{ $item->siswa->nama_lengkap ?? '-' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $score = $item->skor;
                                if ($score >= 80) {
                                    $badgeClass = 'bg-green-50 text-green-700';
                                    $icon = 'fa-star';
                                } elseif ($score >= 60) {
                                    $badgeClass = 'bg-yellow-50 text-yellow-700';
                                    $icon = 'fa-check';
                                } else {
                                    $badgeClass = 'bg-red-50 text-red-700';
                                    $icon = 'fa-exclamation';
                                }
                            @endphp
                            <span class="{{ $badgeClass }} px-3 py-1 rounded-full text-xs font-bold inline-flex items-center gap-2">
                                <i class="fas {{ $icon }}"></i>{{ $score }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-center text-sm text-gray-600">{{ $item->waktu }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-gray-400 text-4xl mb-3"></i>
                                <p class="text-gray-500 font-medium">Belum ada data nilai untuk kategori ini</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@empty
<div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
    <!-- Table Header -->
    <div class="bg-gradient-to-r from-[var(--headline)] to-blue-600 p-6 text-white">
        <h2 class="text-xl font-bold">Daftar Nilai Kuis</h2>
        <p class="text-blue-100 text-sm mt-1">Data nilai semua siswa dari setiap kategori</p>
    </div>
    <div class="px-6 py-12 text-center">
        <div class="flex flex-col items-center justify-center">
            <i class="fas fa-inbox text-gray-400 text-4xl mb-3"></i>
            <p class="text-gray-500 font-medium">Belum ada data nilai</p>
            <p class="text-gray-400 text-sm mt-1">Data nilai akan muncul di sini setelah siswa mengerjakan kuis</p>
        </div>
    </div>
</div>
@endforelse

<style>
    /* Custom Pagination Styling */
    .pagination {
        gap: 0.5rem;
    }
    
    .pagination a, .pagination span {
        padding: 0.5rem 0.75rem;
        border-radius: 0.375rem;
        border: 1px solid #e5e7eb;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }
    
    .pagination a:hover {
        background-color: var(--button);
        color: var(--button-text);
        border-color: var(--button);
    }
    
    .pagination .active span {
        background-color: var(--button);
        color: var(--button-text);
        border-color: var(--button);
    }
</style>
@endsection
