@extends('layouts.siswa')

@section('title', 'Siswa | Topik 3 | Menalar')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-xl p-1 sm:p-4 mb-4 text-white flex items-center gap-4">
        <img src="{{ asset('img/logo ayo menalar.png') }}" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-md bg-white p-1">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Ayo Menalar</h1>
            <p class="text-sm sm:text-base text-purple-100 mt-1">Topik: Metode Pemisahan Campuran</p>
        </div>
    </div>

    <!-- Informasi -->
    <div class="bg-white rounded-2xl shadow-lg p-1 mb-4 border-l-4 border-purple-500">
        <div class="flex gap-4">
            <div class="bg-purple-100 p-3 rounded-lg h-fit">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" 
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-2">💡 Tahap Menalar</h2>
                <p class="text-gray-700 leading-relaxed">
                    Pada tahap <b>menalar</b>, kamu diajak untuk menganalisis hubungan antara
                    <b>jenis campuran</b> dan <b>metode pemisahan campuran</b> yang tepat.
                </p>
            </div>
        </div>
    </div>

    <!-- Petunjuk -->
    <div class="bg-white rounded-2xl shadow-lg p-1 mb-5 border-l-4 border-indigo-500">
        <div class="flex gap-4">
            <div class="bg-indigo-100 p-3 rounded-lg h-fit">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" 
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-3">📝 Petunjuk Pengerjaan</h2>
                <ul class="space-y-2 text-gray-700 list-disc ml-4">
                    <li>Baca setiap soal dengan teliti.</li>
                    <li>Perhatikan gambar contoh campuran yang disajikan</li>
                    <li>Gunakan pengetahuan tentang campuran homogen, heterogen, larutan, suspensi, dan koloid</li>
                    <li>Isilah jawaban secara singkat dan jelas (cukup 1–2 kata)</li>
                    <li>Pastikan seluruh kolom jawaban terisi sebelum menekan tombol selesai</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- 🧪 Gambar -->
<div class="bg-white rounded-2xl shadow-lg p-1 mb-3">
    <h2 class="font-bold text-base mb-2 text-gray-800">🧪 Contoh Jenis Campuran</h2>
    <div class="grid grid-cols-3 gap-2">
        <img src="{{ asset('img/larutan.png') }}" alt="Larutan" class="rounded-lg shadow text-base">
        <img src="{{ asset('img/suspensi.png') }}" alt="Suspensi" class="rounded-lg shadow text-base">
        <img src="{{ asset('img/koloid.jpg') }}" alt="Koloid" class="rounded-lg shadow text-base">
    </div>
</div>


    <!-- ✍️ Soal -->
    <div class="bg-white rounded-2xl shadow-lg p-3 mb-3">
        <h2 class="text-base font-bold text-gray-800 mb-3">✍️ Jawablah Pertanyaan Berikut</h2>

        <form id="questionForm" action="{{ route('menanya.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id_kategori" value="2">
            <input type="hidden" name="next" value="materi2.mengkomunikasikan">

            <label class="block font-bold">1. Campuran air dan gula disebut?</label>
            <input type="hidden" name="pertanyaan[]" value="Campuran air dan gula disebut?">
            <input type="text" name="jawaban[]" class="w-full p-2 border rounded mt-2" required>

            <label class="block font-bold mt-4">2. Campuran air dan pasir termasuk?</label>
            <input type="hidden" name="pertanyaan[]" value="Campuran air dan pasir termasuk?">
            <input type="text" name="jawaban[]" class="w-full p-2 border rounded mt-2" required>

            <label class="block font-bold mt-4">3. Campuran yang tercampur merata disebut?</label>
            <input type="hidden" name="pertanyaan[]" value="Campuran yang tercampur merata disebut?">
            <input type="text" name="jawaban[]" class="w-full p-2 border rounded mt-2" required>

            <label class="block font-bold mt-4">4. Susu termasuk jenis campuran?</label>
            <input type="hidden" name="pertanyaan[]" value="Susu termasuk jenis campuran?">
            <input type="text" name="jawaban[]" class="w-full p-2 border rounded mt-2" required>

            <label class="block font-bold mt-4">5. Metode pemisahan pasir dan air adalah?</label>
            <input type="hidden" name="pertanyaan[]" value="Metode pemisahan pasir dan air adalah?">
            <input type="text" name="jawaban[]" class="w-full p-2 border rounded mt-2" required>

            <button type="submit"
                class="mt-6 px-6 py-2 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg shadow hover:scale-105 transition">
                ✅ Selesai
            </button>
        </form>
    </div>

</div>

<script>
    document.getElementById('questionForm').addEventListener('submit', function(event) {
        let inputs = document.querySelectorAll('input[required]');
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
                text: 'Semua jawaban harus diisi!'
            });
        }
    });
</script>
@endsection


