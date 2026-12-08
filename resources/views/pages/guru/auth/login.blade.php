@extends('layouts.auth')

@section('title', 'Login Guru | IPA')

@section('content')
<div class="w-full max-w-6xl grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-10 items-center">
    <div class="hidden md:flex flex-col items-center justify-center text-white">
        <div class="text-center">
            <div class="mb-8">
                <img src="{{ asset('img/logo ayo menalar.png') }}" alt="Logo IPA" class="w-24 h-24 mx-auto rounded-full shadow-lg bg-white p-2">
            </div>
            <h1 class="text-4xl font-bold mb-4">Portal Guru</h1>
            <p class="text-xl text-blue-100 max-w-md leading-relaxed">Kelola pembelajaran, nilai siswa, dan feedback dengan mudah</p>
            <div class="mt-8 grid grid-cols-1 gap-4 text-left">
                <div class="flex items-center bg-white/10 p-4 rounded-lg backdrop-blur-sm">
                    <span>Kelola Kelas</span>
                </div>
                <div class="flex items-center bg-white/10 p-4 rounded-lg backdrop-blur-sm">
                    <span>Pantau Nilai</span>
                </div>
                <div class="flex items-center bg-white/10 p-4 rounded-lg backdrop-blur-sm">
                    <span>Berikan Feedback</span>
                </div>
            </div>
        </div>
    </div>

    <div class="w-full">
        <div class="md:hidden text-white text-center mb-6">
            <img src="{{ asset('img/logo ayo menalar.png') }}" alt="Logo IPA" class="w-16 h-16 mx-auto rounded-full shadow-lg bg-white p-2 mb-3">
            <h1 class="text-2xl font-bold">Login Guru</h1>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden w-full max-w-md mx-auto">
            <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-5 sm:px-8 py-6 sm:py-8">
                <h2 class="text-2xl sm:text-3xl font-bold text-white text-center">Selamat Datang</h2>
                <p class="text-blue-100 text-center mt-2 text-sm sm:text-base">Masuk dengan NIP Anda</p>
            </div>

            <div class="px-5 sm:px-8 py-6 sm:py-8">
                @if ($errors->has('error'))
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg">
                        <div class="flex items-start">
                            <svg class="h-5 w-5 text-red-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"></path>
                            </svg>
                            <span class="text-red-700 font-medium text-sm sm:text-base">{{ $errors->first('error') }}</span>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login_post.guru') }}" class="space-y-5 sm:space-y-6">
                    @csrf

                    <div>
                        <label for="nip" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Induk Pegawai (NIP)</label>
                        <div class="relative">
                            <input type="text" id="nip" name="nip" value="{{ old('nip') }}" placeholder="Masukkan NIP Anda" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition duration-300" required autocomplete="username">
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="Masukkan password Anda" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition duration-300" required autocomplete="current-password">
                            <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-bold py-3 rounded-lg shadow-lg hover:shadow-xl hover:from-blue-700 hover:to-cyan-700 transition duration-300 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 6H6.28l-.31-1.243A1 1 0 005 3H3z"></path>
                        </svg>
                        Masuk Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-4.803m5.604-1.273A9.973 9.973 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.814M9 9h.008v.008H9V9m4 0h.008v.008H13V9M9 17h.008v.008H9V17m4 0h.008v.008H13V17"></path>';
    } else {
        passwordInput.type = 'password';
        eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
    }
}
</script>
@endsection
