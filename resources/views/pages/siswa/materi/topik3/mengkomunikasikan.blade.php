@extends('layouts.siswa')

@section('title', 'Siswa | Topik 3 | Mengkomunikasikan')

@section('content')
@php
    $idKategori = 3;
    $nextRoute = 'materi3.petunjuk_kuis';
    $kesimpulanTopik = 'Kesimpulan tentang materi metode pemisahan campuran';
@endphp
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
  
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-xl p-1 sm:p-4 mb-4 text-white flex items-center gap-4">
        <img src="{{ asset('img/logo ayo menalar.png') }}" alt="Logo IPA" 
             class="w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-md bg-white p-1">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Ayo Mengkomunikasikan</h1>
            <p class="text-sm sm:text-base text-green-100 mt-1">Sampaikan Hasil Pemahamanmu tentang Metode Pemisahan Campuran</p>
        </div>
    </div>

    <!-- Informasi -->
    <div class="bg-white rounded-2xl shadow-lg p-3 sm:p-1 mb-4 border-l-4 border-purple-500">
        <div class="flex items-start gap-4">
            <div class="bg-purple-100 p-3 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800 mb-3">💡 Selamat Datang di Bagian Mengkomunikasikan!</h2>
                <p class="text-gray-700 mb-2 text-base sm:text-lg">
                    Bagian mengkomunikasikan yaitu siswa menyampaikan hasil belajar atau hasil percobaan.
                </p>
                <p class="text-gray-700 mb-0 text-base sm:text-lg">
                    Isi kesimpulan dari materi yang sudah kamu pelajari pada kolom di bawah.
                </p>
            </div>
        </div>
    </div>

<!-- Petunjuk -->
<div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-2xl shadow-lg py-2 px-4 mb-4 border-l-4 border-yellow-400">
    
    <div class="flex items-start gap-3">

        <!-- Icon -->
        <div class="bg-yellow-100 p-2 rounded-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
        </div>

        <!-- Isi -->
        <div class="flex-1">
            <h3 class="text-lg font-bold text-yellow-800 mb-2">
                📋 Petunjuk Pengerjaan Tugas
            </h3>

            <div class="bg-white rounded-xl p-3 border border-yellow-200">
                <ol class="list-decimal pl-5 space-y-2 text-sm text-gray-700">
                    <li>Baca soal dengan teliti dan pahami pertanyaannya.</li>
                    <li>Jawab dengan jelas pada kolom yang tersedia.</li>
                    <li>
                        Klik 
                        <span class="font-bold text-yellow-700">"Kirim"</span> 
                        agar jawaban tersimpan ke guru.
                    </li>
                </ol>
            </div>
        </div>

    </div>
</div>
    
    <!-- Form Pertanyaan -->
    <form id="questionForm" action="{{ route('komunikasi.siswa.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id_kategori" value="{{ $idKategori }}">
        <input type="hidden" name="tipe_aktivitas" value="mengkomunikasikan">
        <input type="hidden" name="next" value="{{ $nextRoute }}">
        
        <!-- Pertanyaan 1 - Purple Gradient -->
        <div class="bg-gradient-to-br from-purple-100 to-pink-100 rounded-2xl shadow-lg p-4 mb-5 border-2 border-purple-300 hover:shadow-xl transition-all duration-300">
            <div class="flex items-start mb-4">
                <div class="bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-full w-10 h-10 flex items-center justify-center text-lg font-bold mr-3 shadow-lg flex-shrink-0">
                    1
                </div>
                <label class="text-lg font-bold text-purple-900">Metode pemisahan campuran dengan cara menuangkan cairan jernih dari endapan disebut?</label>
            </div>
            <input type="hidden" name="pertanyaan[]" value="Metode pemisahan campuran dengan cara menuangkan cairan jernih dari endapan disebut?">
            <textarea 
                name="jawaban[]" 
                placeholder="✍️ Tuliskan jawaban Anda di sini..." 
                class="w-full p-4 border-2 border-purple-300 rounded-xl focus:ring-4 focus:ring-purple-300 focus:border-purple-500 transition-all duration-300 bg-white shadow-inner" 
                rows="3" 
                required
            ></textarea>
        </div>

        <!-- Pertanyaan 2 - Blue Gradient -->
        <div class="bg-gradient-to-br from-blue-100 to-cyan-100 rounded-2xl shadow-lg p-4 mb-5 border-2 border-blue-300 hover:shadow-xl transition-all duration-300">
            <div class="flex items-start mb-4">
                <div class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-full w-10 h-10 flex items-center justify-center text-lg font-bold mr-3 shadow-lg flex-shrink-0">
                    2
                </div>
                <label class="text-lg font-bold text-blue-900">Metode yang digunakan untuk memisahkan ampas kopi dari air kopi adalah?</label>
            </div>
            <input type="hidden" name="pertanyaan[]" value="Metode yang digunakan untuk memisahkan ampas kopi dari air kopi adalah?">
            <textarea 
                name="jawaban[]" 
                placeholder="✍️ Tuliskan jawaban Anda di sini..." 
                class="w-full p-4 border-2 border-blue-300 rounded-xl focus:ring-4 focus:ring-blue-300 focus:border-blue-500 transition-all duration-300 bg-white shadow-inner" 
                rows="3" 
                required
            ></textarea>
        </div>

        <!-- Pertanyaan 3 - Green Gradient -->
        <div class="bg-gradient-to-br from-green-100 to-emerald-100 rounded-2xl shadow-lg p-4 mb-5 border-2 border-green-300 hover:shadow-xl transition-all duration-300">
            <div class="flex items-start mb-4">
                <div class="bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-full w-10 h-10 flex items-center justify-center text-lg font-bold mr-3 shadow-lg flex-shrink-0">
                    3
                </div>
                <label class="text-lg font-bold text-green-900">Pemisahan campuran yang memanfaatkan putaran cepat disebut?</label>
            </div>
            <input type="hidden" name="pertanyaan[]" value="Pemisahan campuran yang memanfaatkan putaran cepat disebut?">
            <textarea 
                name="jawaban[]" 
                placeholder="✍️ Tuliskan jawaban Anda di sini..." 
                class="w-full p-4 border-2 border-green-300 rounded-xl focus:ring-4 focus:ring-green-300 focus:border-green-500 transition-all duration-300 bg-white shadow-inner" 
                rows="3" 
                required
            ></textarea>
        </div>

        <!-- Pertanyaan 4 - Orange Gradient -->
        <div class="bg-gradient-to-br from-orange-100 to-yellow-100 rounded-2xl shadow-lg p-4 mb-5 border-2 border-orange-300 hover:shadow-xl transition-all duration-300">
            <div class="flex items-start mb-4">
                <div class="bg-gradient-to-r from-orange-500 to-yellow-500 text-white rounded-full w-10 h-10 flex items-center justify-center text-lg font-bold mr-3 shadow-lg flex-shrink-0">
                    4
                </div>
                <label class="text-lg font-bold text-orange-900">Metode pemisahan yang menggunakan magnet untuk menarik besi disebut?</label>
            </div>
            <input type="hidden" name="pertanyaan[]" value="Metode pemisahan yang menggunakan magnet untuk menarik besi disebut?">
            <textarea 
                name="jawaban[]" 
                placeholder="✍️ Tuliskan jawaban Anda di sini..." 
                class="w-full p-4 border-2 border-orange-300 rounded-xl focus:ring-4 focus:ring-orange-300 focus:border-orange-500 transition-all duration-300 bg-white shadow-inner" 
                rows="3" 
                required
            ></textarea>
        </div>

        <!-- Pertanyaan 5 - Red/Pink Gradient -->
        <div class="bg-gradient-to-br from-red-100 to-pink-100 rounded-2xl shadow-lg p-4 mb-5 border-2 border-red-300 hover:shadow-xl transition-all duration-300">
            <div class="flex items-start mb-4">
                <div class="bg-gradient-to-r from-red-500 to-pink-500 text-white rounded-full w-10 h-10 flex items-center justify-center text-lg font-bold mr-3 shadow-lg flex-shrink-0">
                    5
                </div>
                <label class="text-lg font-bold text-red-900">Metode pemisahan untuk membuat garam dari air laut adalah?</label>
            </div>
            <input type="hidden" name="pertanyaan[]" value="Metode pemisahan untuk membuat garam dari air laut adalah?">
            <textarea 
                name="jawaban[]" 
                placeholder="✍️ Tuliskan jawaban Anda di sini..." 
                class="w-full p-4 border-2 border-red-300 rounded-xl focus:ring-4 focus:ring-red-300 focus:border-red-500 transition-all duration-300 bg-white shadow-inner" 
                rows="3" 
                required
            ></textarea>
        </div>

        <!-- Kesimpulan -->
         <div class="bg-gradient-to-br from-cyan-100 to-teal-100 rounded-2xl shadow-lg p-4 mb-6 border-2 border-cyan-300 hover:shadow-xl transition-all duration-300">
            <div class="flex items-start mb-4">
                <div class="bg-gradient-to-r from-cyan-500 to-teal-500 text-white rounded-full w-10 h-10 flex items-center justify-center text-lg font-bold mr-3 shadow-lg flex-shrink-0">
                    📝
                </div>
                <label class="text-lg font-bold text-cyan-900">
                    Kesimpulan
                </label>
            </div>
            
            <input type="hidden" name="pertanyaan[]" value="{{ $kesimpulanTopik }}">
            
            <textarea 
            name="jawaban[]" 
            placeholder="✍️ Tuliskan kesimpulan dari materi metode pemisahan campuran yang telah kamu pelajari..."
            class="w-full p-5 border-2 border-cyan-300 rounded-xl focus:ring-4 focus:ring-cyan-300 focus:border-cyan-500 transition-all duration-300 bg-white shadow-inner text-base"
            rows="5"
            required
            ></textarea>

            <p class="text-base text-gray-600 mt-2 italic">✨ Kesimpulan berisi rangkuman singkat dari pemahamanmu tentang materi pembaian campuran.</p>
        </div>


        <!-- Submit Button -->
        <div class="flex justify-center mt-8">
            <button type="submit" class="bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-700 hover:to-blue-700 text-white px-12 py-4 rounded-xl transition-all duration-300 flex items-center justify-center font-bold text-lg shadow-lg hover:shadow-xl transform hover:scale-105">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Kirim Jawaban
            </button>
        </div>
    </form>

    <!-- Button Presentasi Hasil Kerja -->
    <div class="mt-8 flex justify-center">
        <button type="button" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white px-12 py-4 rounded-xl transition-all duration-300 flex items-center justify-center font-bold text-lg shadow-lg hover:shadow-xl transform hover:scale-105" data-bs-toggle="modal" data-bs-target="#presentasiModal">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            📊 Presentasi Hasil Kerja
        </button>
    </div>
</div>

<!-- Modal Presentasi Hasil Kerja -->
<div class="modal fade" id="presentasiModal" tabindex="-1" aria-labelledby="presentasiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-gradient-to-r from-purple-500 to-indigo-600 text-white">
                <h5 class="modal-title" id="presentasiModalLabel">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block mr-2 -mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Data Siswa - Presentasi Hasil Kerja
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info d-flex align-items-center" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        Daftar siswa yang telah mengerjakan topik dengan <strong>ID Kategori: {{ $idKategori }}</strong>
                    </div>
                </div>
                
                <div id="loadingSpinner" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Memuat data siswa...</p>
                </div>
                
                <div id="tableContainer" style="display: none;">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col" class="text-center" style="width: 60px;">No</th>
                                    <th scope="col">Nama Siswa</th>
                                    <th scope="col" class="text-center" style="width: 120px;">Kelas</th>
                                    <th scope="col" class="text-center" style="width: 150px;">Lembar Kerja</th>
                                </tr>
                            </thead>
                            <tbody id="siswaTableBody">
                                <!-- Data akan dimuat via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div id="noDataMessage" style="display: none;" class="text-center py-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-muted mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                    <p class="text-muted">Tidak ada data siswa yang tersedia.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1 -mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Tutup
                </button>
                <button type="button" class="btn btn-primary" id="cetakButton" onclick="cetakData()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1 -mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Tambahkan SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('questionForm').addEventListener('submit', function(e) {
        e.preventDefault(); // Cegah submit default

        Swal.fire({
            title: 'Apakah Anda yakin ingin mengirimkan jawaban ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, kirim!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
            this.submit(); // Submit form setelah konfirmasi
            Swal.fire({
                title: 'Berhasil!',
                text: 'Jawaban Anda telah berhasil dikirim.',
                icon: 'success',
                confirmButtonText: 'OK'
            });
            }
        });
    });

    // Function untuk load data siswa
    function loadDataSiswa() {
        const loadingSpinner = document.getElementById('loadingSpinner');
        const tableContainer = document.getElementById('tableContainer');
        const noDataMessage = document.getElementById('noDataMessage');
        const siswaTableBody = document.getElementById('siswaTableBody');
        
        // Show loading
        loadingSpinner.style.display = 'block';
        tableContainer.style.display = 'none';
        noDataMessage.style.display = 'none';
        
        // Fetch data via AJAX
        fetch('{{ route("presentasi.data") }}?id_kategori={{ $idKategori }}')
            .then(response => response.json())
            .then(data => {
                loadingSpinner.style.display = 'none';
                
                if (data.length > 0) {
                    // Populate table
                    let rows = '';
                    data.forEach((siswa, index) => {
                        rows += `
                            <tr class="align-middle">
                                <td class="text-center fw-bold">${index + 1}</td>
                                <td>${siswa.nama_lengkap}</td>
                                <td class="text-center">
                                    <span class="badge bg-primary">${siswa.kelas}</span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-success" onclick="cetakLembarKerja('${siswa.nisn}')" title="Cetak Lembar Kerja">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                        Cetak
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                    siswaTableBody.innerHTML = rows;
                    tableContainer.style.display = 'block';
                } else {
                    noDataMessage.style.display = 'block';
                }
            })
            .catch(error => {
                loadingSpinner.style.display = 'none';
                noDataMessage.style.display = 'block';
                console.error('Error:', error);
                
                Swal.fire({
                    title: 'Error!',
                    text: 'Gagal memuat data siswa.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
    }
    
    // Load data ketika modal dibuka
    document.getElementById('presentasiModal').addEventListener('shown.bs.modal', function () {
        loadDataSiswa();
    });
    
    // Function untuk cetak daftar siswa
    function cetakData() {
        window.open('{{ route("presentasi.cetak") }}?id_kategori={{ $idKategori }}', '_blank');
    }
    
    // Function untuk cetak lembar kerja per siswa
    function cetakLembarKerja(nisn) {
        const url = '{{ route("presentasi.lembar-kerja", ":nisn") }}'.replace(':nisn', nisn) + '?id_kategori={{ $idKategori }}';
        window.open(url, '_blank');
    }
</script>
@endsection


