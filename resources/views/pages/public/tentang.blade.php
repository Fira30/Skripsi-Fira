@extends('layouts.app')

@section('title', 'IPA | Tentang')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-50 via-white to-cyan-50 py-6">

    <div class="px-3 sm:px-4 lg:px-6">

        <div class="mx-auto max-w-7xl w-full rounded-2xl border border-slate-200 bg-white/90 shadow-xl backdrop-blur overflow-hidden">

            <!-- HEADER -->
            <div class="border-b border-slate-200 bg-gradient-to-r from-teal-700 via-cyan-700 to-sky-700 px-4 py-3 text-white">

                <div class="flex items-center justify-center gap-3 text-center">

                    <!-- ICON -->
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-white/15 ring-1 ring-white/25 shrink-0">
                        <span class="text-xl">ℹ️</span>
                    </div>

                    <!-- TITLE -->
                    <div class="leading-tight">
                        <h2 class="text-xl font-bold sm:text-2xl">
                            Tentang
                        </h2>

                        <p class="text-xs text-cyan-100 sm:text-sm">
                            Media Pembelajaran Interaktif
                        </p>
                    </div>

                </div>
            </div>

            <!-- CONTENT -->
            <div class="p-4 sm:p-6">

                <!-- BUTTON -->
                <div class="mb-6 flex flex-wrap justify-center gap-3">

                    <button
                        type="button"
                        data-target="profil"
                        class="content-btn active inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-300 hover:-translate-y-0.5"
                    >
                        <span>👤</span>
                        <span>Profil</span>
                    </button>

                    <button
                        type="button"
                        data-target="petunjuk"
                        class="content-btn inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:bg-slate-50"
                    >
                        <span>📱</span>
                        <span>Petunjuk</span>
                    </button>

                    <button
                        type="button"
                        data-target="pustaka"
                        class="content-btn inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:bg-slate-50"
                    >
                        <span>📚</span>
                        <span>Pustaka</span>
                    </button>

                </div>

                <!-- ===================================================== -->
                <!-- PROFIL -->
                <!-- ===================================================== -->
                <div id="profil" class="content">

                    <div class="grid gap-5 lg:grid-cols-[180px_1fr] lg:items-start">

                        <!-- FOTO -->
                        <div class="flex justify-center">

                            <div class="flex h-40 w-40 flex-col items-center justify-center rounded-full bg-gradient-to-br from-cyan-100 to-teal-100 shadow-xl ring-4 ring-white">

                                <div class="text-4xl mb-2">👤</div>

                                <h3 class="text-lg font-bold text-slate-800">
                                    Profil
                                </h3>

                            </div>
                        </div>

                        <!-- DATA -->
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 shadow-sm">

                            <p class="text-sm leading-relaxed text-slate-700 text-center">
                                Media pembelajaran interaktif berbasis web pada materi
                                pemisahan campuran untuk siswa kelas VIII.
                            </p>

                            <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">

                                <div class="rounded-xl bg-white p-3 shadow-sm ring-1 ring-slate-200">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Nama
                                    </p>

                                    <p class="mt-1 font-semibold text-slate-900">
                                        Fira Rahmawati
                                    </p>
                                </div>

                                <div class="rounded-xl bg-white p-3 shadow-sm ring-1 ring-slate-200">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Instansi
                                    </p>

                                    <p class="mt-1 font-semibold text-slate-900 break-words text-sm">
                                        Universitas Lambung Mangkurat
                                    </p>
                                </div>

                                <div class="rounded-xl bg-white p-3 shadow-sm ring-1 ring-slate-200">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Fakultas
                                    </p>

                                    <p class="mt-1 font-semibold text-slate-900 text-sm">
                                        Fakultas Keguruan dan Ilmu Pendidikan
                                    </p>
                                </div> 

                                <div class="rounded-xl bg-white p-3 shadow-sm ring-1 ring-slate-200">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Jurusan
                                    </p>

                                    <p class="mt-1 font-semibold text-slate-900">
                                        S1 Pendidikan Komputer
                                    </p>
                                </div>

                                <div class="rounded-xl bg-white p-3 shadow-sm ring-1 ring-slate-200 sm:col-span-2 lg:col-span-1">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Pembimbing 1
                                    </p>

                                    <p class="mt-1 font-semibold text-slate-900 text-sm">
                                        Dr. Andi Ichsan Mahardika, M.Pd.
                                    </p>
                                </div>

                                <div class="rounded-xl bg-white p-3 shadow-sm ring-1 ring-slate-200 sm:col-span-2 lg:col-span-1">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Pembimbing 2
                                    </p>

                                    <p class="mt-1 font-semibold text-slate-900 text-sm">
                                        Muhammad Hifdzi Adini, S.Kom., M.T.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===================================================== -->
                <!-- PETUNJUK -->
                <!-- ===================================================== -->
                <div id="petunjuk" class="content hidden">

                    <div class="rounded-2xl border border-cyan-100 bg-gradient-to-br from-cyan-50 to-white p-4 shadow-sm">

                        <!-- ISI -->
                        <div class="grid gap-6 xl:grid-cols-[1.4fr_0.9fr] items-start">

                            <!-- GAMBAR -->
                            <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-lg">

                                <img
                                    src="{{ asset('img/petunjukk.png') }}"
                                    alt="Petunjuk aplikasi"
                                    class="w-full rounded-xl object-contain cursor-zoom-in"
                                    onclick="zoomImage(event)"
                                >

                            </div>

                            <!-- KETERANGAN -->
                            <div class="space-y-4">

                                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                                    <h4 class="font-bold text-cyan-700 mb-2">
                                        1. Sidebar
                                    </h4>

                                    <p class="text-sm leading-relaxed text-slate-700">
                                        Berisi menu navigasi sub-bab materi pembelajaran.
                                        Website media pembelajaran ini menggunakan pendekatan saintifik melalui kegiatan mengamati, menanya, mencoba, menalar, dan mengkomunikasikan pada setiap topik.
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                                    <h4 class="font-bold text-cyan-700 mb-2">
                                        2. Konten Materi
                                    </h4>

                                    <p class="text-sm leading-relaxed text-slate-700">
                                        Menampilkan isi materi pembelajaran yang dipelajari siswa.
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                                    <h4 class="font-bold text-cyan-700 mb-2">
                                        3. Kuis
                                    </h4>

                                    <p class="text-sm leading-relaxed text-slate-700">
                                        Berisi kuis interaktif yang digunakan untuk mengukur pemahaman siswa terhadap materi.
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                                    <h4 class="font-bold text-cyan-700 mb-2">
                                        4. Evaluasi
                                    </h4>

                                    <p class="text-sm leading-relaxed text-slate-700">
                                        Berisi evaluasi akhir pembelajaran untuk mengetahui hasil belajar siswa.
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                                    <h4 class="font-bold text-cyan-700 mb-2">
                                        5. Umpan Balik
                                    </h4>

                                    <p class="text-sm leading-relaxed text-slate-700">
                                        Menampilkan umpan balik atau feedback dari guru terhadap hasil pekerjaan siswa.
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===================================================== -->
                <!-- PUSTAKA -->
                <!-- ===================================================== -->
                <div id="pustaka" class="content hidden">

                    <div class="rounded-2xl border border-amber-100 bg-gradient-to-br from-amber-50 to-white p-5 shadow-sm">

                        <div class="mb-5 flex items-center justify-center gap-2 text-center">

                            <span class="text-2xl">📚</span>

                            <h3 class="text-xl font-bold text-slate-900 sm:text-2xl">
                                Daftar Pustaka
                            </h3>

                        </div>

                        <ul class="space-y-3 text-sm leading-relaxed text-slate-700">

                            <li class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                                <em>Panduan Guru IPA SMP/MTs Kelas VIII (Edisi Revisi)</em>.
                                Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi.
                            </li>

                            <li class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                                <em>Ilmu pengetahuan alam untuk SMP/MTs kelas VIII</em>.
                                Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi.
                            </li>

                        </ul>
                    </div>
                </div>

                <!-- BUTTON HOME -->
                <div class="mt-6 flex justify-center">

                    <a
                        href="{{ route('home.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-teal-700 to-cyan-700 px-6 py-3 text-sm font-semibold text-white shadow-lg transition-all duration-300 hover:-translate-y-0.5"
                    >
                        <span>🏠</span>
                        <span>Beranda</span>
                    </a>

                </div>

            </div>
        </div>
    </div>
</div>

<script>
    function zoomImage(event) {

        const modal = document.createElement('div');

        modal.style.position = 'fixed';
        modal.style.inset = '0';
        modal.style.backgroundColor = 'rgba(15, 23, 42, 0.9)';
        modal.style.display = 'flex';
        modal.style.alignItems = 'center';
        modal.style.justifyContent = 'center';
        modal.style.padding = '1rem';
        modal.style.zIndex = '1000';

        const img = document.createElement('img');

        img.src = event.target.src;
        img.alt = event.target.alt || 'Preview image';

        img.style.maxWidth = '95vw';
        img.style.maxHeight = '95vh';
        img.style.borderRadius = '18px';
        img.style.boxShadow = '0 20px 60px rgba(0, 0, 0, 0.4)';
        img.style.background = '#fff';

        modal.appendChild(img);

        modal.addEventListener('click', function () {
            document.body.removeChild(modal);
        });

        document.body.appendChild(modal);
    }

    function showContent(id, button) {

        document.querySelectorAll('.content').forEach(function (el) {
            el.classList.add('hidden');
        });

        document.querySelectorAll('.content-btn').forEach(function (btn) {
            btn.classList.remove('active', 'bg-slate-900', 'text-white');
            btn.classList.add('bg-white', 'text-slate-700');
        });

        const target = document.getElementById(id);

        if (target) {
            target.classList.remove('hidden');
        }

        if (button) {
            button.classList.add('active', 'bg-slate-900', 'text-white');
            button.classList.remove('bg-white', 'text-slate-700');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.content-btn').forEach(function (button) {

            button.addEventListener('click', function () {
                showContent(button.dataset.target, button);
            });

        });

        const firstButton = document.querySelector('.content-btn');

        if (firstButton) {
            firstButton.click();
        }
    });
</script>
@endsection