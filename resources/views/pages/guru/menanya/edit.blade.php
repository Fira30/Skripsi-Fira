@extends('layouts.guru')

@section('title', 'Guru | Edit Menanya')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <h1 class="text-xl sm:text-2xl font-bold text-white mb-4 p-2 sm:p-2 bg-sky-900 rounded-lg">
        Edit Nilai & Feedback Menanya
    </h1>

    <!-- Keterangan Penskoran -->
    <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-800 p-1 rounded-lg mb-4 shadow-sm">
        <h2 class="font-bold text-base mb-2">📘 Petunjuk Penskoran</h2>

        <div class="space-y-1 text-xs sm:text-sm">
            <p>• Rentang skor yang dapat diberikan adalah <span class="font-bold">0 – 100</span>.</p>

            <p>• Penilaian disesuaikan dengan kualitas jawaban siswa terhadap pertanyaan yang diberikan.</p>

            <p>• Semakin lengkap, tepat, dan sesuai jawaban siswa, maka semakin tinggi nilai yang diberikan.</p>

            <p>• Nilai akhir dihitung berdasarkan tingkat ketepatan jawaban siswa kemudian dikonversi ke skala <span class="font-bold">0 – 100</span>.</p>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg p-4 sm:p-6 border border-stone-700 w-full">
        <div class="space-y-4 mb-6">
            <div>
                <p class="text-sm font-semibold text-gray-600">NISN</p>
                <p class="text-gray-800">{{ $menanya->nisn }}</p>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-600">Pertanyaan</p>
                <p class="text-gray-800">{{ $menanya->pertanyaan }}</p>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-600">Jawaban Siswa</p>
                <p class="text-gray-800">{{ $menanya->jawaban ?: '-' }}</p>
            </div>
        </div>

        <form action="{{ route('menanya.guru.update', ['id' => $menanya->id_feedback]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="nilai" class="block text-gray-700 font-semibold mb-2">
                    Nilai
                </label>

                <input
                    id="nilai"
                    type="number"
                    name="nilai"
                    min="0"
                    max="100"
                    value="{{ old('nilai', $menanya->nilai) }}"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
                    required
                >

                <p class="text-sm text-gray-500 mt-1">
                    Masukkan nilai antara 0 sampai 100.
                </p>
            </div>

            <div class="mb-4">
                <label for="feedback_guru" class="block text-gray-700 font-semibold mb-2">
                    Feedback Guru
                </label>

                <textarea
                    id="feedback_guru"
                    name="feedback_guru"
                    rows="4"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
                    required>{{ old('feedback_guru', $menanya->feedback_guru) }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row justify-between gap-3 mt-6">
                <a href="{{ route('menanya.index') }}"
                   class="w-full sm:w-auto text-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-md">
                    Batal
                </a>

                <button type="submit"
                        class="w-full sm:w-auto px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection