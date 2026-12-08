@extends('layouts.auth')

@section('title', 'IPA | Login')

@section('content')
<div class="flex flex-col md:flex-row-reverse bg-white rounded-2xl shadow-2xl overflow-hidden max-w-5xl w-full">
    
    {{-- 🔹 Bagian kanan: gambar --}}
    <div class="relative w-full md:w-1/2 h-64 md:h-auto">
        <img src="{{ asset('img/formlogin_gambar.jpg') }}" 
             alt="Belajar IPA" 
             class="w-full h-full object-cover">

        <div class="absolute inset-0 bg-gradient-to-tr from-[#00214d]/80 to-[#00bcd4]/60 flex flex-col items-center justify-center text-center p-6">
            <h2 class="text-white text-3xl font-extrabold drop-shadow-md">
                Selamat Datang!
            </h2>

            <p class="text-white mt-3 text-sm md:text-base max-w-xs">
                Materi Pemisahan Campuran di Sekitar Kita✨
            </p>
        </div>
    </div>

    {{-- 🔹 Bagian kiri: form login --}}
    <div class="w-full md:w-1/2 p-8 flex flex-col justify-center bg-gradient-to-br from-white to-gray-50">

        <h2 class="text-3xl font-extrabold text-[var(--headline)] text-center mb-8">
            Login Siswa
        </h2>

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login_post.siswa') }}" method="POST" class="space-y-5">
            @csrf

            {{-- NISN --}}
            <div>
                <label for="nisn" class="block text-[var(--headline)] font-semibold mb-2">
                    NISN
                </label>

                <input 
                    type="text" 
                    id="nisn" 
                    name="nisn" 
                    value="{{ old('nisn') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-4 focus:ring-[#00214d]/40 focus:outline-none transition duration-300"
                    placeholder="Masukkan NISN Anda"
                    required>
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-[var(--headline)] font-semibold mb-2">
                    Password
                </label>

                <input 
                    type="password" 
                    id="password" 
                    name="password"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-4 focus:ring-[#00214d]/40 focus:outline-none transition duration-300"
                    placeholder="Masukkan Password Anda"
                    required>

                {{-- Lupa Password --}}
                @if (Route::has('password.request.siswa'))
                    <div class="text-right mt-2">
                        <a href="{{ route('password.request.siswa') }}"
                           class="text-sm text-blue-600 hover:underline font-semibold">
                            Lupa Password?
                        </a>
                    </div>
                @endif
            </div>

            {{-- Tombol Login --}}
            <button type="submit"
                class="w-full bg-[#00214d] text-white py-2 rounded-lg font-semibold shadow-md hover:bg-[#003370] transition duration-300 transform hover:scale-105">
                Masuk Sekarang
            </button>
        </form>

        {{-- Register --}}
        <p class="text-center mt-6 text-gray-600 text-sm">
            Belum punya akun?
            <a href="{{ route('register.siswa') }}"
               class="text-[var(--secondary)] font-semibold hover:underline">
                Daftar di sini
            </a>
        </p>

    </div>
</div>
@endsection