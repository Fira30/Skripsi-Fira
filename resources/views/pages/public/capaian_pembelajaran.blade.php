@extends('layouts.app')

@section('title', 'IPA | Capaian Pembelajaran')

@section('content')

    <!-- Konten Capaian Pembelajaran -->
    <div class="max-w-4xl mx-auto p-6 mt-6 space-y-6">
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-8 border-[var(--headline)] hover:shadow-xl transition-shadow">
            <h2 class="text-2xl font-bold text-[var(--headline)] mb-4">Capaian Pembelajaran</h2>
            <p class="mb-4">
                Berikut adalah capaian pembelajaran yang diharapkan dapat dicapai siswa dalam memahami materi <b>Pemisahan Campuran di Sekitar Kita</b>:
            </p>
        </div>

        <!-- Section 1 -->
        <section class="bg-white p-6 rounded-xl shadow-lg border-l-8 border-[var(--button)] hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-start">
                
                <div>
                    <h3 class="text-xl font-semibold text-[var(--headline)] mb-2">✅ Capaian Pembelajaran:</h3>
                    <p class="mb-4">
                        Di akhir pembelajaran <b><i>Bab 6</i></b>, peserta didik diharapkan mampu:
                    </p>
                    <ul class="list-disc list-inside space-y-2 marker:text-[var(--button)]">
                        <li class="hover:text-[var(--headline)] transition-colors"><b><i>Mengidentifikasi</i></b> berbagai bentuk dan sumber energi yang digunakan dalam kehidupan sehari-hari.</li>
                        <li class="hover:text-[var(--headline)] transition-colors"><b><i>Menjelaskan</i></b> pentingnya energi bagi kehidupan serta dampak penggunaan energi secara berlebihan terhadap lingkungan dan ketersediaannya di masa depan.</li>
                        <li class="hover:text-[var(--headline)] transition-colors"><b><i>Membedakan</i></b> antara sumber energi terbarukan dan tidak terbarukan, serta memberikan contoh penggunaannya.</li>
                        <li class="hover:text-[var(--headline)] transition-colors"><b><i>Menyampaikan</i></b> pendapat tentang solusi atas ancaman krisis energi berdasarkan hasil pengamatan dan informasi yang dikumpulkan.</li>
                        <li class="hover:text-[var(--headline)] transition-colors"><b><i>Mengembangkan</i></b> sikap peduli dan bertanggung jawab terhadap penggunaan energi dalam kehidupan sehari-hari melalui tindakan nyata seperti hemat energi.</li>
                        <li class="hover:text-[var(--headline)] transition-colors"><b><i>Menyampaikan</i></b> hasil pengamatan, analisis, dan solusi dalam bentuk lisan atau tulisan menggunakan media digital atau nondigital.</li>
                    </ul>
                    <p class="mt-4">
                        Rumusan ini juga mendukung penguatan dimensi <b><i>Profil Pelajar Pancasila</i></b>, khususnya:
                    </p>
                    <ul class="list-disc list-inside space-y-2 marker:text-[var(--button)]">
                        <li class="hover:text-[var(--headline)] transition-colors"><b><i>Bernalar kritis</i></b> (analisis krisis energi dan sumber energinya),</li>
                        <li class="hover:text-[var(--headline)] transition-colors"><b><i>Mandiri</i></b> (mengambil langkah hemat energi),</li>
                        <li class="hover:text-[var(--headline)] transition-colors"><b><i>Bergotong royong</i></b> (mengusulkan solusi kolektif),</li>
                        <li class="hover:text-[var(--headline)] transition-colors">serta <b><i>berakhlak mulia</i></b> terhadap lingkungan.</li>
                    </ul>
                </div>
    </div>
@endsection