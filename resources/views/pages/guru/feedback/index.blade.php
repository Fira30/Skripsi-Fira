@extends('layouts.guru')

@section('title', 'Guru | Feedback Siswa')

@section('content')
<!-- Header Section -->
<div class="mb-12">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-[var(--headline)] mb-2">
            <i class="fas fa-comment-dots mr-3 text-[var(--button)]"></i>Feedback Siswa
        </h1>
        <p class="text-gray-600 text-lg">Pilih topik untuk memberikan feedback kepada siswa</p>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Topik 1: Campuran di Sekitar Kita</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $topik1_count }}</p>
                    <p class="text-gray-500 text-xs mt-1">Feedback Pending</p>
                </div>
                <div class="bg-blue-500 bg-opacity-20 p-4 rounded-lg h-fit">
                    <i class="fas fa-hourglass-half text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Topik 2: Pembagian Campuran</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $topik2_count }}</p>
                    <p class="text-gray-500 text-xs mt-1">Feedback Pending</p>
                </div>
                <div class="bg-green-500 bg-opacity-20 p-4 rounded-lg h-fit">
                    <i class="fas fa-hourglass-half text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Topik 3: Metode Pemisahan</p>
                    <p class="text-3xl font-bold text-purple-600 mt-2">{{ $topik3_count }}</p>
                    <p class="text-gray-500 text-xs mt-1">Feedback Pending</p>
                </div>
                <div class="bg-purple-500 bg-opacity-20 p-4 rounded-lg h-fit">
                    <i class="fas fa-hourglass-half text-purple-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Stats -->
    <div class="mt-6 bg-gradient-to-r from-orange-50 to-orange-100 rounded-lg p-6 border-l-4 border-orange-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-semibold">Total Feedback Pending</p>
                <p class="text-3xl font-bold text-[var(--headline)] mt-2">{{ $feedbacks->count() }}</p>
            </div>
            <div class="bg-orange-500 bg-opacity-20 p-4 rounded-lg">
                <i class="fas fa-chart-bar text-orange-600 text-3xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Navigation Cards to Topik Pages -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Topik 1 Card -->
    <a href="{{ route('feedback.guru.topik', 1) }}" class="group">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 hover:shadow-2xl transition-all duration-300 transform hover:scale-105 h-full">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-8 text-white text-center">
                <i class="fas fa-flask text-5xl mb-4 opacity-80"></i>
                <h2 class="text-2xl font-bold">Topik 1</h2>
            </div>

            <!-- Body -->
            <div class="p-6 space-y-4 text-center">
                <p class="text-lg font-semibold text-[var(--headline)]">Campuran di Sekitar Kita</p>
                <div class="bg-blue-50 rounded-lg p-4">
                    <p class="text-blue-600 text-3xl font-bold">{{ $topik1_count }}</p>
                    <p class="text-blue-600 text-sm mt-1">Feedback Menunggu</p>
                </div>
                <button class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:shadow-lg text-white px-4 py-3 rounded-lg font-medium transition-all duration-200 group-hover:scale-105">
                    <i class="fas fa-arrow-right mr-2"></i>Lihat Feedback
                </button>
            </div>
        </div>
    </a>

    <!-- Topik 2 Card -->
    <a href="{{ route('feedback.guru.topik', 2) }}" class="group">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 hover:shadow-2xl transition-all duration-300 transform hover:scale-105 h-full">
            <!-- Header -->
            <div class="bg-gradient-to-r from-green-500 to-green-600 p-8 text-white text-center">
                <i class="fas fa-flask text-5xl mb-4 opacity-80"></i>
                <h2 class="text-2xl font-bold">Topik 2</h2>
            </div>

            <!-- Body -->
            <div class="p-6 space-y-4 text-center">
                <p class="text-lg font-semibold text-[var(--headline)]">Pembagian Campuran</p>
                <div class="bg-green-50 rounded-lg p-4">
                    <p class="text-green-600 text-3xl font-bold">{{ $topik2_count }}</p>
                    <p class="text-green-600 text-sm mt-1">Feedback Menunggu</p>
                </div>
                <button class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:shadow-lg text-white px-4 py-3 rounded-lg font-medium transition-all duration-200 group-hover:scale-105">
                    <i class="fas fa-arrow-right mr-2"></i>Lihat Feedback
                </button>
            </div>
        </div>
    </a>

    <!-- Topik 3 Card -->
    <a href="{{ route('feedback.guru.topik', 3) }}" class="group">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 hover:shadow-2xl transition-all duration-300 transform hover:scale-105 h-full">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-8 text-white text-center">
                <i class="fas fa-flask text-5xl mb-4 opacity-80"></i>
                <h2 class="text-2xl font-bold">Topik 3</h2>
            </div>

            <!-- Body -->
            <div class="p-6 space-y-4 text-center">
                <p class="text-lg font-semibold text-[var(--headline)]">Metode Pemisahan Campuran</p>
                <div class="bg-purple-50 rounded-lg p-4">
                    <p class="text-purple-600 text-3xl font-bold">{{ $topik3_count }}</p>
                    <p class="text-purple-600 text-sm mt-1">Feedback Menunggu</p>
                </div>
                <button class="w-full bg-gradient-to-r from-purple-500 to-purple-600 hover:shadow-lg text-white px-4 py-3 rounded-lg font-medium transition-all duration-200 group-hover:scale-105">
                    <i class="fas fa-arrow-right mr-2"></i>Lihat Feedback
                </button>
            </div>
        </div>
    </a>
</div>

@endsection
