@extends('layouts.auth')

@section('title', 'IPA | Register')

@section('content')
    <div class="bg-white p-6 md:p-8 rounded-lg shadow-lg border border-[var(--stroke)] w-full max-w-md mx-auto">
        <h2 class="text-2xl md:text-3xl font-bold text-[var(--headline)] mb-2 text-center">Registrasi Siswa</h2>
        <p class="text-center text-gray-500 text-sm md:text-base mb-6">
            Daftar akun siswa Anda untuk mengakses platform
        </p>

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded text-sm md:text-base">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded text-sm md:text-base">
                {!! session('success') !!}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded text-sm md:text-base">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register_post.siswa') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Nama Lengkap --}}
            <div>
                <label for="nama" class="block text-[var(--paragraph)] font-medium text-sm md:text-base mb-2">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="nama" 
                       name="nama" 
                       value="{{ old('nama') }}" 
                       placeholder="Masukkan nama lengkap Anda" 
                       required 
                       class="w-full px-3 md:px-4 py-2 md:py-3 border border-gray-300 rounded-md md:rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--button)] focus:border-transparent text-sm md:text-base @error('nama') border-red-500 @enderror">
                @error('nama')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- NISN --}}
            <div>
                <label for="nisn" class="block text-[var(--paragraph)] font-medium text-sm md:text-base mb-2">
                    NISN <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="nisn" 
                       name="nisn" 
                       value="{{ old('nisn') }}" 
                       placeholder="Masukkan NISN Anda" 
                       inputmode="numeric" 
                       pattern="[0-9]+" 
                       oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                       minlength="10"
                       maxlength="15"
                       required 
                       class="w-full px-3 md:px-4 py-2 md:py-3 border border-gray-300 rounded-md md:rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--button)] focus:border-transparent text-sm md:text-base @error('nisn') border-red-500 @enderror">
                <p class="text-gray-500 text-xs md:text-sm mt-1">Nomor Induk Siswa (10-15 digit)</p>
                @error('nisn')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal Lahir field removed --}}

            {{-- Sekolah --}}
            <div>
                <label for="sekolah" class="block text-[var(--paragraph)] font-medium text-sm md:text-base mb-2">
                    Sekolah
                </label>
                <input type="text" 
                       id="sekolah" 
                       name="sekolah" 
                       value="SMPN 27 Banjarmasin" 
                       readonly 
                       class="w-full px-3 md:px-4 py-2 md:py-3 border border-gray-300 rounded-md md:rounded-lg bg-gray-100 text-gray-700 focus:outline-none text-sm md:text-base cursor-not-allowed">
            </div>
    
            {{-- Kelas --}}
            <div>
                <label for="kelas" class="block text-[var(--paragraph)] font-medium text-sm md:text-base mb-2">
                    Kelas <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="kelas" 
                       name="kelas" 
                       value="{{ old('kelas') }}" 
                       placeholder="Contoh: 7A, 8B, 9C" 
                       required 
                       class="w-full px-3 md:px-4 py-2 md:py-3 border border-gray-300 rounded-md md:rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--button)] focus:border-transparent text-sm md:text-base @error('kelas') border-red-500 @enderror">
                @error('kelas')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-[var(--paragraph)] font-medium text-sm md:text-base mb-2">
                    Password <span class="text-red-500">*</span>
                </label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       placeholder="Masukkan password Anda (minimal 8 karakter)" 
                       minlength="8"
                       required 
                       class="w-full px-3 md:px-4 py-2 md:py-3 border border-gray-300 rounded-md md:rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--button)] focus:border-transparent text-sm md:text-base @error('password') border-red-500 @enderror">
                <p class="text-gray-500 text-xs md:text-sm mt-1">Minimal 8 karakter, kombinasikan dengan huruf dan angka</p>
                @error('password')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Button Submit --}}
            <button type="submit" 
                    class="w-full bg-[var(--button)] hover:opacity-90 text-[var(--button-text)] py-3 px-4 rounded-md md:rounded-lg font-semibold transition duration-200 text-sm md:text-base mt-6">
                Daftar
            </button>
        </form>

        {{-- Login Link --}}
        <p class="text-center mt-4 md:mt-6 text-[var(--paragraph)] text-sm md:text-base">
            Sudah punya akun? 
            <a href="{{ route('login.siswa') }}" class="text-[var(--button)] font-semibold hover:underline">
                Login di sini
            </a>
        </p>
    </div>
@endsection
