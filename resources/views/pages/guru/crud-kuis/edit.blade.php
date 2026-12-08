@extends('layouts.guru')

@section('title', 'Guru | Edit Kuis')

@section('content')
<!-- Header Section -->
<div class="mb-8">
    <div class="flex items-start sm:items-center gap-3 sm:gap-4 mb-6">
        <a href="{{ route('kuis.index') }}" class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 transition-colors duration-200">
            <i class="fas fa-chevron-left"></i>
        </a>
        <div>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[var(--headline)] mb-2">
                <i class="fas fa-edit mr-3 text-[var(--button)]"></i>Edit Kuis
            </h1>
            <p class="text-sm sm:text-base text-gray-600">Perbarui soal latihan yang sudah ada</p>
        </div>
    </div>
</div>

<!-- Form Card -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
    <!-- Form Header -->
    <div class="bg-gradient-to-r from-[var(--headline)] to-blue-600 p-6 text-white">
        <h2 class="text-xl font-bold">Form Edit Soal Kuis</h2>
        <p class="text-blue-100 text-sm mt-1">Perbarui informasi soal kuis dengan data yang benar</p>
    </div>

    <!-- Form Content -->
    <div class="p-4 sm:p-6 lg:p-8">
        <form action="{{ route('crud-kuis.update', ['id' => $kuis->id_kuis]) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Info Card -->
            <div class="mb-8 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-lg">
                <div class="flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-600 text-lg"></i>
                    <p class="text-blue-700 font-medium">ID Kuis: <span class="font-bold">#{{ $kuis->id_kuis }}</span></p>
                </div>
            </div>

            <!-- Kategori Field -->
            <div class="mb-8">
                <label class="block text-gray-700 font-semibold mb-4 text-lg">
                    <i class="fas fa-folder-open text-[var(--button)] mr-2"></i>Pilih Kategori
                </label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="relative">
                        <input type="radio" name="id_kategori" value="1" {{ old('id_kategori', $kuis->id_kategori ?? '') == '1' ? 'checked' : '' }} class="sr-only peer" />
                        <div class="p-4 border-2 border-gray-200 rounded-lg cursor-pointer transition-all duration-200 peer-checked:border-[var(--button)] peer-checked:bg-blue-50 hover:border-blue-300">
                            <i class="fas fa-bolt text-yellow-500 text-2xl mb-2"></i>
                            <p class="font-semibold text-gray-800">Campuran di Sekitar Kita</p>
                            <p class="text-sm text-gray-500">Kategori 1</p>
                        </div>
                    </label>
                    <label class="relative">
                        <input type="radio" name="id_kategori" value="2" {{ old('id_kategori', $kuis->id_kategori ?? '') == '2' ? 'checked' : '' }} class="sr-only peer" />
                        <div class="p-4 border-2 border-gray-200 rounded-lg cursor-pointer transition-all duration-200 peer-checked:border-[var(--button)] peer-checked:bg-blue-50 hover:border-blue-300">
                            <i class="fas fa-oil-can text-gray-600 text-2xl mb-2"></i>
                            <p class="font-semibold text-gray-800">Pembagian Campuran</p>
                            <p class="text-sm text-gray-500">Kategori 2</p>
                        </div>
                    </label>
                    <label class="relative">
                        <input type="radio" name="id_kategori" value="3" {{ old('id_kategori', $kuis->id_kategori ?? '') == '3' ? 'checked' : '' }} class="sr-only peer" />
                        <div class="p-4 border-2 border-gray-200 rounded-lg cursor-pointer transition-all duration-200 peer-checked:border-[var(--button)] peer-checked:bg-blue-50 hover:border-blue-300">
                            <i class="fas fa-sun text-yellow-400 text-2xl mb-2"></i>
                            <p class="font-semibold text-gray-800">Metode Pemisahan</p>
                            <p class="text-sm text-gray-500">Kategori 3</p>
                        </div>
                    </label>
                </div>
                @error('id_kategori')
                    <p class="text-red-500 text-sm mt-3 flex items-center gap-2">
                        <i class="fas fa-exclamation-circle"></i>{{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Pertanyaan Field -->
            <div class="mb-8">
                <label class="block text-gray-700 font-semibold mb-3 text-lg">
                    <i class="fas fa-question-circle text-[var(--button)] mr-2"></i>Pertanyaan
                </label>
                <textarea name="pertanyaan" rows="4" placeholder="Masukkan pertanyaan kuis..."
                          class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[var(--button)] focus:ring-2 focus:ring-blue-200 transition-all duration-200">{{ old('pertanyaan', $kuis->pertanyaan ?? '') }}</textarea>
                @error('pertanyaan')
                    <p class="text-red-500 text-sm mt-2 flex items-center gap-2">
                        <i class="fas fa-exclamation-circle"></i>{{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Opsi Fields -->
            <div class="mb-8 p-4 sm:p-6 bg-gray-50 rounded-lg border border-gray-200">
                <h3 class="text-lg font-semibold text-[var(--headline)] mb-6">
                    <i class="fas fa-list-ol text-[var(--button)] mr-2"></i>Pilihan Jawaban
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Opsi A -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <span class="inline-flex w-6 h-6 bg-blue-500 text-white text-xs font-bold rounded items-center justify-center mr-2">A</span>
                            Opsi A
                        </label>
                        <input type="text" name="opsi_a" placeholder="Masukkan pilihan jawaban A" value="{{ old('opsi_a', $kuis->opsi_a ?? '') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[var(--button)] focus:ring-2 focus:ring-blue-200 transition-all duration-200" />
                        @error('opsi_a')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Opsi B -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <span class="inline-flex w-6 h-6 bg-purple-500 text-white text-xs font-bold rounded items-center justify-center mr-2">B</span>
                            Opsi B
                        </label>
                        <input type="text" name="opsi_b" placeholder="Masukkan pilihan jawaban B" value="{{ old('opsi_b', $kuis->opsi_b ?? '') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[var(--button)] focus:ring-2 focus:ring-blue-200 transition-all duration-200" />
                        @error('opsi_b')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Opsi C -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <span class="inline-flex w-6 h-6 bg-green-500 text-white text-xs font-bold rounded items-center justify-center mr-2">C</span>
                            Opsi C
                        </label>
                        <input type="text" name="opsi_c" placeholder="Masukkan pilihan jawaban C" value="{{ old('opsi_c', $kuis->opsi_c ?? '') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[var(--button)] focus:ring-2 focus:ring-blue-200 transition-all duration-200" />
                        @error('opsi_c')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Opsi D -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <span class="inline-flex w-6 h-6 bg-red-500 text-white text-xs font-bold rounded items-center justify-center mr-2">D</span>
                            Opsi D
                        </label>
                        <input type="text" name="opsi_d" placeholder="Masukkan pilihan jawaban D" value="{{ old('opsi_d', $kuis->opsi_d ?? '') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[var(--button)] focus:ring-2 focus:ring-blue-200 transition-all duration-200" />
                        @error('opsi_d')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Jawaban Benar Field -->
            <div class="mb-8">
                <label class="block text-gray-700 font-semibold mb-4 text-lg">
                    <i class="fas fa-check-circle text-[var(--button)] mr-2"></i>Jawaban Benar
                </label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach(['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D'] as $value => $label)
                        <label class="relative">
                            <input type="radio" name="jawaban_benar" value="{{ $value }}" {{ old('jawaban_benar', $kuis->jawaban_benar ?? '') == $value ? 'checked' : '' }} class="sr-only peer" />
                            <div class="p-4 border-2 border-gray-200 rounded-lg cursor-pointer text-center transition-all duration-200 peer-checked:border-green-500 peer-checked:bg-green-50 hover:border-green-300">
                                <div class="w-8 h-8 rounded-full border-2 border-gray-300 mx-auto mb-2 flex items-center justify-center text-sm font-bold peer-checked:border-green-500 peer-checked:bg-green-500 peer-checked:text-white">
                                    {{ strtoupper($label) }}
                                </div>
                                <p class="text-sm font-medium text-gray-700">Pilihan {{ $label }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('jawaban_benar')
                    <p class="text-red-500 text-sm mt-3 flex items-center gap-2">
                        <i class="fas fa-exclamation-circle"></i>{{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 mt-10 pt-6 border-t border-gray-200">
                <a href="{{ route('kuis.index') }}"
                   class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-semibold transition-colors duration-200">
                   <i class="fas fa-times"></i>Batal
                </a>
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 bg-[var(--button)] hover:bg-blue-600 text-white rounded-lg font-semibold transition-colors duration-200 shadow-lg">
                        <i class="fas fa-save"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
