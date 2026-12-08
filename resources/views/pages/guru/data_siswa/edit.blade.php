@extends('layouts.guru')

@section('title', 'Guru | Data Siswa | Edit')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <h1 class="text-xl sm:text-2xl font-bold text-white mb-4 p-3 sm:p-4 bg-sky-900 rounded-lg">Edit Data Siswa</h1>

    <!-- Form Edit -->
    <div class="bg-white shadow-md rounded-lg p-4 sm:p-6 border border-stone-700 w-full">
        <form action="{{ route('data_siswa.update', ['nisn' => $murid->nisn]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">NISN</label>
                <input type="text" name="nisn" value="{{ $murid->nisn }}" readonly
                       class="w-full px-4 py-2 border rounded-md bg-gray-100 text-gray-700" />
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $murid->nama_lengkap) }}"
                       class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400" />
                @error('nama_lengkap')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Kelas</label>
                <input type="text" name="kelas" value="{{ old('kelas', $murid->kelas) }}"
                       class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400" />
                @error('kelas')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Sekolah</label>
                <input type="text" name="sekolah" value="SMPN 27 Banjarmasin" readonly
                       class="w-full px-4 py-2 border rounded-md bg-gray-100 text-gray-700" />
            </div>

            <!-- Tambahkan field lain sesuai kebutuhan -->

            <div class="flex flex-col sm:flex-row justify-between gap-3 mt-6">
                <a href="{{ route('data_siswa.index') }}"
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
