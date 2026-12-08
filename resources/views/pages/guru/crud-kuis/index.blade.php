@extends('layouts.guru')

@section('title', 'Guru | Daftar Kuis')

@section('content')
<!-- Header Section -->
<div class="mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[var(--headline)] mb-2">
                <i class="fas fa-list mr-3 text-[var(--button)]"></i>Daftar Kuis
            </h1>
            <p class="text-sm sm:text-base text-gray-600">Kelola semua soal latihan dan kuis pembelajaran</p>
        </div>
        <a href="{{ route('crud-kuis.create') }}" class="inline-flex items-center justify-center gap-2 bg-[var(--button)] hover:bg-blue-600 text-white px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg font-semibold transition-colors duration-200 shadow-lg w-full sm:w-auto">
            <i class="fas fa-plus"></i>
            <span>Tambah Kuis</span>
        </a>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg alert-success" id="successAlert">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                <div>
                    <p class="text-green-800 font-semibold">Berhasil!</p>
                    <p class="text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Total Kuis</p>
                    <p class="text-2xl font-bold text-[var(--headline)]">{{ $totalKuis ?? 0 }}</p>
                </div>
                <div class="bg-blue-500 bg-opacity-20 p-3 rounded-lg">
                    <i class="fas fa-list-check text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel untuk Menampilkan Data -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
    <!-- Table Header dengan Search/Filter -->
    <div class="bg-gradient-to-r from-[var(--headline)] to-blue-600 p-6 text-white">
        <h2 class="text-xl font-bold">Daftar Soal Kuis</h2>
        <p class="text-blue-100 text-sm mt-1">Kelola dan edit soal latihan</p>
    </div>

    <div class="md:hidden p-4 space-y-3">
        @forelse($kuis as $item)
            <div class="rounded-xl border border-gray-200 p-4 bg-gray-50">
                <div class="flex items-start justify-between gap-3">
                    <span class="text-xs font-semibold text-gray-500">#{{ $loop->iteration + ($kuis->currentPage() - 1) * $kuis->perPage() }}</span>
                    <span class="bg-yellow-50 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Jawaban {{ strtoupper($item->jawaban_benar) }}</span>
                </div>

                <p class="mt-2">
                    <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">{{ $item->kategori->nama_kategori ?? '-' }}</span>
                </p>

                <p class="mt-3 text-sm text-gray-700 leading-relaxed">{{ Str::limit($item->pertanyaan, 120) }}</p>

                <div class="mt-3 flex items-center gap-3">
                    <a href="{{ route('crud-kuis.edit', $item->id_kuis) }}" class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-yellow-100 text-yellow-700 font-semibold text-sm">Edit</a>
                    <form action="{{ route('crud-kuis.destroy', $item->id_kuis) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin ingin menghapus kuis ini?')" class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-red-100 text-red-700 font-semibold text-sm">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="px-6 py-12 text-center">
                <div class="flex flex-col items-center justify-center">
                    <i class="fas fa-inbox text-gray-400 text-4xl mb-3"></i>
                    <p class="text-gray-500 font-medium">Belum ada data kuis</p>
                    <p class="text-gray-400 text-sm mt-1">Klik tombol "Tambah Kuis" untuk membuat soal latihan baru</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Table Responsive -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full min-w-[950px]" id="myTable">
            <thead>
                <tr class="bg-gray-100 border-b-2 border-gray-300">
                    <th class="px-4 py-4 text-left text-sm font-semibold text-[var(--headline)] w-12">No</th>
                    <th class="px-4 py-4 text-left text-sm font-semibold text-[var(--headline)] w-28">Kategori</th>
                    <th class="px-4 py-4 text-left text-sm font-semibold text-[var(--headline)] min-w-[300px]">Pertanyaan</th>
                    <th class="px-4 py-4 text-center text-sm font-semibold text-[var(--headline)] w-20">Jawaban</th>
                    <th class="px-4 py-4 text-center text-sm font-semibold text-[var(--headline)] w-24 sticky right-0 bg-gray-100 z-10">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($kuis as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-600 font-medium">{{ $loop->iteration + ($kuis->currentPage() - 1) * $kuis->perPage() }}</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">
                                {{ $item->kategori->nama_kategori ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700 break-words">
                            {{ Str::limit($item->pertanyaan, 200) }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="bg-yellow-50 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">
                                {{ strtoupper($item->jawaban_benar) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center sticky right-0 bg-white z-10">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('crud-kuis.edit', $item->id_kuis) }}" class="text-yellow-600 hover:text-yellow-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('crud-kuis.destroy', $item->id_kuis) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Yakin ingin menghapus kuis ini?')" class="text-red-600 hover:text-red-800" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-gray-400 text-4xl mb-3"></i>
                                <p class="text-gray-500 font-medium">Belum ada data kuis</p>
                                <p class="text-gray-400 text-sm mt-1">Klik tombol "Tambah Kuis" untuk membuat soal latihan baru</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="mt-6 flex justify-center">
    <div class="bg-white rounded-lg shadow-md p-2 sm:p-4 overflow-x-auto max-w-full">
        {{ $kuis->links() }}
    </div>
</div>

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

    /* Alert Auto-dismiss */
    #successAlert {
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(() => {
            const alert = document.getElementById('successAlert');
            if(alert) {
                alert.style.transition = 'opacity 0.3s ease-out';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }
        }, 5000);
    });
</script>
@endsection
