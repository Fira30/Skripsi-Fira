@extends('layouts.siswa')

@section('title', 'Siswa | Umpan Balik')

@section('content')
<div class="w-[95%] mx-auto">

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-xl p-2 mb-8 text-white flex items-center">
        <div class="bg-white p-3 rounded-full mr-5 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                <path d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12h-8v2h8v-2zm0-3h-8v2h8V11zm0-3H4V6h14v2z"/>
            </svg>
        </div>
        <div>
            <h1 class="text-3xl font-bold">Umpan Balik (Feedback)</h1>
            <p class="text-blue-100 mt-1">Lihat Feedback Dari Guru Anda</p>
        </div>
    </div>

    <!-- Statistik -->
    @if ($feedbacks->count() > 0)
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <div class="flex items-center mb-4">
            <div class="bg-purple-100 p-3 rounded-lg mr-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h2 class="text-lg font-bold text-gray-800">📊 Total Umpan Balik Diterima</h2>
        </div>
        <p class="text-3xl font-bold text-purple-600">{{ $feedbacks->count() }} Feedback</p>
    </div>
    @endif

    <!-- Data Feedback Cards -->
    @forelse ($feedbacks as $i => $item)
        <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow duration-300">
            <!-- Header Card -->
            <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-6 border-b border-gray-200">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <div class="flex items-center">
                            <span class="text-xs font-bold text-white bg-blue-600 rounded-full w-6 h-6 flex items-center justify-center mr-3">{{ $i + 1 }}</span>
                            <h3 class="text-lg font-bold text-gray-800">
                                @if ($item->id_kategori == 1)
                                    📚 Topik 1 - Campuran di Sekitar Kita
                                @elseif ($item->id_kategori == 2)
                                    🔬 Topik 2 - Pembagian Campuran
                                @elseif ($item->id_kategori == 3)
                                    ⚗️ Topik 3 - Metode Pemisahan Campuran
                                @else
                                    📖 Topik Tidak Diketahui
                                @endif
                            </h3>
                        </div>
                    </div>
                    <span class="text-xs font-semibold text-gray-600 bg-white px-3 py-1 rounded-full">
                        📅 {{ \Carbon\Carbon::parse($item->datetime)->format('d M Y') }}
                    </span>
                </div>
            </div>

            <!-- Content Card -->
            <div class="p-6 space-y-5">
                <!-- Pertanyaan -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-4 border-l-4 border-blue-400">
                    <h4 class="text-sm font-bold text-blue-700 mb-2 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Pertanyaan Anda
                    </h4>
                    <p class="text-gray-700 leading-relaxed">{{ $item->pertanyaan ?? '-' }}</p>
                </div>

                <!-- Jawaban -->
                <div class="bg-gradient-to-r from-green-50 to-teal-50 rounded-lg p-4 border-l-4 border-green-400">
                    <h4 class="text-sm font-bold text-green-700 mb-2 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Jawaban Anda
                    </h4>
                    <p class="text-gray-700 leading-relaxed">{{ $item->jawaban }}</p>
                </div>

                <!-- Feedback Guru -->
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg p-4 border-l-4 border-purple-400">
                    <h4 class="text-sm font-bold text-purple-700 mb-2 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Umpan Balik Guru
                    </h4>
                    @if ($item->feedback_guru)
                        <p class="text-gray-700 leading-relaxed font-semibold">{{ $item->feedback_guru }}</p>
                    @else
                        <p class="text-gray-500 italic">Belum ada umpan balik dari guru untuk pertanyaan ini.</p>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <div class="flex justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Umpan Balik</h3>
            <p class="text-gray-600 mb-4">Anda belum menerima umpan balik dari guru. Terus belajar dan tanyakan jika ada yang kurang dipahami! 📚</p>
            <a href="{{ route('dashboard.siswa') }}" class="inline-block bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-lg hover:shadow-lg transition">
                Kembali ke Dashboard
            </a>
        </div>
    @endforelse

    <!-- Pagination -->
    @if ($feedbacks->count() > 0)
    <div class="mt-8 flex justify-center">
        {{ $feedbacks->links() }}
    </div>
    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
