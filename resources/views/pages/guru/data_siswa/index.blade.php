@extends('layouts.guru')

@section('title', 'Guru | Data Siswa')

@section('content')
<!-- Header Section -->
<div class="mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[var(--headline)] mb-2">
                <i class="fas fa-users mr-3 text-[var(--button)]"></i>Data Siswa
            </h1>
            <p class="text-sm sm:text-base text-gray-600">Kelola dan pantau informasi semua siswa dalam kelas Anda</p>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Total Siswa</p>
                    <p class="text-2xl font-bold text-[var(--headline)]">{{ $murids->total() }}</p>
                </div>
                <div class="bg-blue-500 bg-opacity-20 p-3 rounded-lg">
                    <i class="fas fa-graduation-cap text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-4 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Halaman Saat Ini</p>
                    <p class="text-2xl font-bold text-[var(--headline)]">{{ $murids->count() }} dari {{ $murids->total() }}</p>
                </div>
                <div class="bg-purple-500 bg-opacity-20 p-3 rounded-lg">
                    <i class="fas fa-list-ul text-purple-600 text-xl"></i>
                </div>
            </div>
        </div> -->
    </div>
</div>

<!-- Tabel untuk Menampilkan Data -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
    <!-- Table Header dengan Search/Filter -->
    <div class="bg-gradient-to-r from-[var(--headline)] to-blue-600 p-6 text-white">
        <h2 class="text-xl font-bold">Daftar Siswa</h2>
        <p class="text-blue-100 text-sm mt-1">Kelola dan edit informasi siswa</p>
    </div>

    <!-- Table Responsive -->
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px]" id="myTable">
            <thead>
                <tr class="bg-gray-100 border-b-2 border-gray-300">
                    <th class="px-6 py-4 text-left text-sm font-semibold text-[var(--headline)]">No</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-[var(--headline)]">NISN</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-[var(--headline)]">Nama Lengkap</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-[var(--headline)]">Sekolah</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-[var(--headline)]">Kelas</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-[var(--headline)]">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($murids as $i => $murid)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 text-sm text-gray-600 font-medium">{{ $i + $murids->firstItem() }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">{{ $murid->nisn }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-[var(--headline)]">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--button)] to-cyan-500 flex items-center justify-center text-white font-bold mr-3">
                                    {{ substr($murid->nama_lengkap, 0, 1) }}
                                </div>
                                {{ $murid->nama_lengkap }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">SMPN 27 Banjarmasin</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="bg-purple-50 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">{{ $murid->kelas }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-col sm:flex-row justify-center gap-2">
                                <a href="{{ route('data_siswa.edit', ['nisn' => $murid->nisn]) }}" class="inline-flex items-center gap-2 bg-yellow-50 hover:bg-yellow-100 text-yellow-600 hover:text-yellow-700 px-3 py-2 rounded-lg transition-colors duration-200 font-medium text-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                    <span class="hidden md:inline">Edit</span>
                                </a>
                                <form action="{{ route('data_siswa.destroy', ['nisn' => $murid->nisn]) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin ingin menghapus data siswa ini?')" class="inline-flex items-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 px-3 py-2 rounded-lg transition-colors duration-200 font-medium text-sm" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                        <span class="hidden md:inline">Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-gray-400 text-4xl mb-3"></i>
                                <p class="text-gray-500 font-medium">Belum ada data siswa</p>
                                <p class="text-gray-400 text-sm mt-1">Data siswa akan muncul di sini setelah ditambahkan</p>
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
        {{ $murids->links() }}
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
</style>
@endsection
