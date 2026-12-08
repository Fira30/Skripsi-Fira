@extends('layouts.guru')

@section('title', 'Guru | Setting KKM')

@section('content')
<!-- Header Section -->
<div class="mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[var(--headline)] mb-2">
                <i class="fas fa-sliders-h mr-3 text-[var(--button)]"></i>Setting KKM
            </h1>
            <p class="text-sm sm:text-base text-gray-600">Atur Kriteria Ketuntasan Minimal untuk setiap kategori</p>
        </div>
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

    <!-- Stat Card -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-gradient-to-br from-cyan-50 to-cyan-100 rounded-lg p-4 border-l-4 border-cyan-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Total Kategori</p>
                    <p class="text-2xl font-bold text-[var(--headline)]">{{ $totalKategori ?? 0 }}</p>
                </div>
                <div class="bg-cyan-500 bg-opacity-20 p-3 rounded-lg">
                    <i class="fas fa-layer-group text-cyan-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Rata-rata KKM</p>
                    <p class="text-2xl font-bold text-[var(--headline)]">{{ number_format($avgKkm ?? 0, 1) }}</p>
                </div>
                <div class="bg-blue-500 bg-opacity-20 p-3 rounded-lg">
                    <i class="fas fa-calculator text-blue-600 text-xl"></i>
                </div>
            </div>
        </div> -->

        <!-- <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Status</p>
                    <p class="text-2xl font-bold text-green-600"><i class="fas fa-check-circle mr-2"></i>Aktif</p>
                </div>
                <div class="bg-green-500 bg-opacity-20 p-3 rounded-lg">
                    <i class="fas fa-cogs text-green-600 text-xl"></i>
                </div>
            </div>
        </div> -->
    </div>
</div>

<!-- Form Card -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
    <!-- Form Header -->
    <div class="bg-gradient-to-r from-[var(--headline)] to-blue-600 p-6 text-white">
        <h2 class="text-xl font-bold">Pengaturan Nilai KKM Kategori</h2>
        <p class="text-blue-100 text-sm mt-1">Atur nilai minimum kelulusan untuk setiap kategori pembelajaran</p>
    </div>

    <!-- Form Content -->
    <div class="p-4 sm:p-6 lg:p-8">
        <form action="{{ route('kkm.update') }}" method="POST">
            @csrf

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px]">
                    <thead>
                        <tr class="bg-gray-100 border-b-2 border-gray-300">
                            <th class="px-6 py-4 text-left text-sm font-semibold text-[var(--headline)]">No</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-[var(--headline)]">Kategori</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-[var(--headline)]">Nilai KKM</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($kkm as $index => $item)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 text-sm text-gray-600 font-medium">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex items-center gap-3">
                                        @if ($item->id_kategori == 1)
                                            <i class="fas fa-flask text-cyan-500 text-lg"></i>
                                            <span class="font-medium text-gray-800">Campuran di Sekitar Kita</span>
                                        @elseif ($item->id_kategori == 2)
                                            <i class="fas fa-filter text-teal-500 text-lg"></i>
                                            <span class="font-medium text-gray-800">Pembagian Campuran</span>
                                        @elseif ($item->id_kategori == 3)
                                            <i class="fas fa-microscope text-indigo-500 text-lg"></i>
                                            <span class="font-medium text-gray-800">Metode Pemisahan Campuran</span>
                                        @else
                                            <i class="fas fa-star-half text-amber-500 text-lg"></i>
                                            <span class="font-medium text-gray-800">Evaluasi</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <input type="number" name="kkm[{{ $item->id_kkm }}]" value="{{ $item->nilai_kkm }}" min="0" max="100" class="w-24 px-4 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[var(--button)] focus:ring-2 focus:ring-blue-200 text-center text-lg font-semibold text-[var(--headline)]" />
                                        <span class="text-gray-500 font-medium"></span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-inbox text-gray-400 text-4xl mb-3"></i>
                                        <p class="text-gray-500 font-medium">Belum ada kategori</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('dashboard.guru') }}"
                   class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-semibold transition-colors duration-200">
                   <i class="fas fa-times"></i>Batal
                </a>
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 bg-[var(--button)] hover:bg-blue-600 text-white rounded-lg font-semibold transition-colors duration-200 shadow-lg">
                        <i class="fas fa-save"></i>Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>

<style>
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
