@extends('layouts.siswa')

@section('title', 'Siswa | Topik 3 | Menanya')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-xl p-1 sm:p-4 mb-4 text-white flex items-center gap-4">
        <img src="{{ asset('img/logo ayo menanya.png') }}" alt="Logo IPA" 
             class="w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-md bg-white p-1">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Ayo Menanya</h1>
            <p class="text-sm sm:text-base text-green-100 mt-1">Topik: Campuran di Sekitar Kita</p>
        </div>
    </div>

    <!-- Informasi -->
    <div class="bg-white rounded-2xl shadow-lg p-1 sm:p-4 mb-4 border-l-4 border-purple-500">
        <div class="flex items-start gap-4">
            <div class="bg-purple-100 p-3 rounded-lg">
                <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800 mb-3">💡 Selamat Datang di Bagian Menanya!</h2>
                <p class="text-gray-700 mb-0 text-base">
                    Bagian menanya yaitu siswa merumuskan pertanyaan setelah mengamati objek atau masalah.
                </p>
            </div>
        </div>
    </div>

    <!-- Informasi Section -->
    <div class="bg-white rounded-2xl shadow-lg p-1 sm:p-4 mb-4 border-l-4 border-indigo-500">
        <div class="flex items-start gap-4">
            <div class="bg-indigo-100 p-3 rounded-lg">
                <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800 mb-3">📝 Petunjuk Pengerjaan</h2>
                <p class="text-gray-700 text-base sm:text-lg mb-2">Sekarang, buatlah pertanyaan dan jawaban berdasarkan materi campuran di sekitar kita.</p>
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-3 rounded-lg mt-2">
                    <p class="text-base font-semibold text-yellow-800">💡 Tips: <span class="font-normal">Perhatikan contoh nomor 1 sebagai panduan.</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="bg-white rounded-2xl shadow-lg p-4 sm:p-5 mb-5">
        <div class="flex items-center mb-5 gap-3">
            <div class="bg-purple-100 p-3 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">✏️ Form Pertanyaan & Jawaban</h2>
        </div>

        <form id="questionForm" action="{{ route('menanya.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id_kategori" value="1">
            <input type="hidden" name="tipe_aktivitas" value="menanya">
            <input type="hidden" name="next" value="materi.mencoba">

            <!-- Contoh Soal -->
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-4 mb-5 border-2 border-green-200 w-full text-lg">
                <div class="flex items-start">
                    <div class="bg-green-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold mr-4 mt-1">
                        1
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800 text-lg mb-3 flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Sebutkan satu contoh campuran yang ada di sekitar kita!
                        </p>

                        <div class="bg-white rounded-lg p-4 border-l-4 border-green-500">
                            <p class="text-base font-semibold text-green-700 mb-2">✅ Jawaban:</p>
                            <p class="text-gray-700 text-lg">Contoh campuran yang ada di sekitar kita adalah <span class="font-semibold text-green-600">udara</span>.</p>
                        </div>

                        <div class="mt-3 bg-blue-50 rounded-lg p-3 border-l-4 border-blue-400">
                            <p class="text-lg font-semibold text-blue-700">📌 Contoh ini sebagai panduan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Input Dinamis -->
            <?php for ($i = 2; $i <= 5; $i++): ?>
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-4 mb-5 border-2 border-purple-200 hover:shadow-lg transition-all duration-300 w-full">
                <div class="flex items-start">
                    <div class="bg-gradient-to-br from-purple-500 to-pink-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold mr-4 mt-1">
                        <?= $i ?>
                    </div>
                    <div class="flex-1">

                        <!-- Pertanyaan -->
                        <div class="mb-4">
                            <label class="flex items-center text-lg font-semibold text-gray-700 mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Pertanyaan:
                            </label>
                            <input 
                                type="text" 
                                name="pertanyaan[]" 
                                placeholder="Tuliskan pertanyaan kamu di sini..." 
                                class="w-full px-4 py-3 border-2 border-purple-200 rounded-lg text-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all duration-300" 
                                required>
                        </div>

                        <!-- Jawaban -->
                        <div>
                            <label class="flex items-center text-lg font-semibold text-gray-700 mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Jawaban:
                            </label>
                            <textarea 
                                name="jawaban[]" 
                                placeholder="Tuliskan jawaban kamu di sini..." 
                                rows="3"
                                class="w-full px-4 py-3 border-2 border-pink-200 rounded-lg text-lg focus:border-pink-500 focus:ring-2 focus:ring-pink-200 outline-none transition-all duration-300 resize-none" 
                                required></textarea>
                        </div>

                    </div>
                </div>
            </div>
            <?php endfor; ?>

            <!-- Submit -->
            <div class="flex justify-end mt-8">
                <button 
                    type="submit" 
                    class="group bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-4 rounded-xl shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-300 flex items-center font-semibold text-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 group-hover:animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    Kirim Jawaban
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.getElementById('questionForm').addEventListener('submit', function(event) {
    let inputs = document.querySelectorAll('input[required], textarea[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
        }
    });

    if (!isValid) {
        event.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Oops...',
            text: 'Silahkan isi semua kolom pertanyaan dan jawaban!'
        });
    } else {
        event.preventDefault();
        
        // Show success popup
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Pertanyaan dan jawaban Anda telah disimpan!',
            confirmButtonColor: '#3b82f6',
            confirmButtonText: 'Lanjutkan ke Materi Berikutnya',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: (modal) => {
                setTimeout(() => {
                    modal.querySelector('.swal2-confirm').click();
                }, 3000);
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit form
                document.getElementById('questionForm').submit();
            }
        });
    }
});
</script>
@endsection


