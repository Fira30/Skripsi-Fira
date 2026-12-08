@extends('layouts.app')

@section('title', 'IPA | Beranda')

@section('content')

<!-- ================= HERO SECTION ================= -->
<section class="relative min-h-screen flex items-center bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 text-white overflow-hidden pt-20">

    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -left-40 w-80 h-80 bg-cyan-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-40 -right-40 w-80 h-80 bg-indigo-500/20 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/2 left-1/2 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
    </div>

    <!-- Grid Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div style="background-image: linear-gradient(0deg, transparent 24%, rgba(255, 255, 255, 0.05) 25%, rgba(255, 255, 255, 0.05) 26%, transparent 27%, transparent 74%, rgba(255, 255, 255, 0.05) 75%, rgba(255, 255, 255, 0.05) 76%, transparent 77%, transparent); background-size: 50px 50px;"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center py-20">
        <!-- Text Content -->
        <div class="space-y-8" data-aos="fade-right" data-aos-duration="1000">
            <!-- Badge -->
            <h1 class="text-5xl md:text-6xl xl:text-7xl font-black leading-tight">
                <span class="bg-gradient-to-r from-cyan-400 via-blue-400 to-indigo-400 bg-clip-text text-transparent block">Pemisahan Campuran</span>
                <span class="text-white">di Sekitar Kita</span>
            </h1>


            <!-- CTA Buttons -->
            <div class="flex flex-wrap gap-4 pt-8">
                <a href="{{ route('login.siswa') }}" class="group relative inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full font-bold text-slate-900 shadow-lg hover:shadow-cyan-500/50 transition-all duration-300 hover:scale-105 overflow-hidden">
                    <span class="absolute inset-0 bg-gradient-to-r from-blue-500 to-cyan-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-full"></span>
                    <span class="relative flex items-center gap-2">
                        <i class="fas fa-rocket"></i>
                        Mulai Belajar Sekarang
                    </span>
                </a>
                <!-- <a href="#materi" class="group inline-flex items-center gap-2 px-8 py-4 border-2 border-cyan-400 text-cyan-300 rounded-full font-bold hover:bg-cyan-500/10 transition-all duration-300 hover:border-cyan-300">
                    <i class="fas fa-book"></i>
                    Lihat Materi
                </a> -->
            </div>
        </div>

        <!-- Illustration -->
        <div class="relative flex justify-center" data-aos="fade-left" data-aos-duration="1000">
            <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/30 to-indigo-500/30 rounded-3xl blur-3xl"></div>
            <div class="absolute inset-0 rounded-3xl border border-cyan-400/30"></div>
            <img src="{{ asset('img/ilustrasi sains.jpg') }}" alt="Ilustrasi Sains" class="relative w-10/12 md:w-8/12 lg:w-9/12 drop-shadow-2xl animate-float rounded-2xl mx-auto hover:scale-105 transition-transform duration-300">
        </div>
    </div>

    <!-- Scroll Indicator -->
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </div>
</section>

<!-- ================= MATERI SECTION ================= -->
<!-- <section id="materi" class="relative py-32 bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 text-white overflow-hidden"> -->
    <!-- Background Decoration -->
    <!-- <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6"> -->
        <!-- Section Header -->
        <!-- <div class="text-center mb-20" data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-cyan-500/20 border border-cyan-400/50 rounded-full px-4 py-2 mb-8 backdrop-blur-sm">
                <i class="fas fa-lightbulb text-cyan-400"></i>
                <span class="text-sm font-semibold text-cyan-200">Metode Pembelajaran</span>
            </div>

            <h2 class="text-5xl md:text-6xl font-black mb-6">
                Cara Seru Memahami
                <span class="bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">Pemisahan Campuran</span>
            </h2>
            <p class="text-xl text-slate-300 max-w-3xl mx-auto leading-relaxed">
                Kenali berbagai metode pemisahan campuran melalui contoh sederhana yang sering kamu temui dalam kehidupan sehari-hari
            </p>
        </div> -->

        <!-- Cards Grid -->
        <!-- <div class="grid grid-cols-1 md:grid-cols-3 gap-8"> -->
            <!-- Card 1: Filtrasi -->
            <!-- <div class="group relative" data-aos="fade-up" data-aos-delay="0">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/20 to-blue-500/20 rounded-2xl blur-xl group-hover:blur-2xl transition-all duration-300 opacity-0 group-hover:opacity-100"></div>
                <div class="relative bg-gradient-to-br from-slate-800/80 to-slate-700/80 backdrop-blur border border-cyan-400/30 rounded-2xl p-8 h-full hover:border-cyan-400/60 transition-all duration-300 group-hover:scale-105 transform"> -->
                    <!-- Icon Container -->
                    <!-- <div class="w-24 h-24 mx-auto mb-8 flex items-center justify-center bg-gradient-to-br from-cyan-500/30 to-blue-500/30 rounded-2xl group-hover:from-cyan-500/50 group-hover:to-blue-500/50 transition-all duration-300 border border-cyan-400/30">
                        <svg class="w-12 h-12 text-cyan-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6 2h12v3H6V2zm1 5h10l-1 15H8l-1-15zm3 2v11h2V9h-2zm4 0v11h2V9h-2z"/>
                        </svg>
                    </div> -->

                    <!-- Content -->
                    <!-- <h3 class="text-2xl font-bold mb-4 text-center text-cyan-300">Filtrasi</h3>
                    <p class="text-slate-300 text-center leading-relaxed mb-6">
                        Pisahkan padatan dari cairan menggunakan saringan, seperti menyaring teh atau kopi.
                    </p> -->

                    <!-- Bottom Accent -->
                    <!-- <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-cyan-400 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-b-2xl"></div> -->

                    <!-- Hover Number -->
                    <!-- <div class="absolute top-6 right-6 text-lg font-bold text-cyan-400/30 group-hover:text-cyan-400/60 transition-all duration-300">01</div>
                </div>
            </div> -->

            <!-- Card 2: Pengendapan -->
            <!-- <div class="group relative" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500/20 to-indigo-500/20 rounded-2xl blur-xl group-hover:blur-2xl transition-all duration-300 opacity-0 group-hover:opacity-100"></div>
                <div class="relative bg-gradient-to-br from-slate-800/80 to-slate-700/80 backdrop-blur border border-blue-400/30 rounded-2xl p-8 h-full hover:border-blue-400/60 transition-all duration-300 group-hover:scale-105 transform"> -->
                    <!-- Icon Container -->
                    <!-- <div class="w-24 h-24 mx-auto mb-8 flex items-center justify-center bg-gradient-to-br from-blue-500/30 to-indigo-500/30 rounded-2xl group-hover:from-blue-500/50 group-hover:to-indigo-500/50 transition-all duration-300 border border-blue-400/30">
                        <svg class="w-12 h-12 text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                        </svg>
                    </div> -->

                    <!-- Content -->
                    <!-- <h3 class="text-2xl font-bold mb-4 text-center text-blue-300">Pengendapan</h3>
                    <p class="text-slate-300 text-center leading-relaxed mb-6">
                        Padatan akan mengendap di dasar cairan jika dibiarkan, seperti lumpur di air sungai.
                    </p> -->

                    <!-- Bottom Accent -->
                    <!-- <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-blue-400 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-b-2xl"></div> -->

                    <!-- Hover Number -->
                    <!-- <div class="absolute top-6 right-6 text-lg font-bold text-blue-400/30 group-hover:text-blue-400/60 transition-all duration-300">02</div>
                </div>
            </div> -->

            <!-- Card 3: Penguapan -->
            <!-- <div class="group relative" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/20 to-purple-500/20 rounded-2xl blur-xl group-hover:blur-2xl transition-all duration-300 opacity-0 group-hover:opacity-100"></div>
                <div class="relative bg-gradient-to-br from-slate-800/80 to-slate-700/80 backdrop-blur border border-indigo-400/30 rounded-2xl p-8 h-full hover:border-indigo-400/60 transition-all duration-300 group-hover:scale-105 transform"> -->
                    <!-- Icon Container -->
                    <!-- <div class="w-24 h-24 mx-auto mb-8 flex items-center justify-center bg-gradient-to-br from-indigo-500/30 to-purple-500/30 rounded-2xl group-hover:from-indigo-500/50 group-hover:to-purple-500/50 transition-all duration-300 border border-indigo-400/30">
                        <svg class="w-12 h-12 text-indigo-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 9.5c0 1.38-1.12 2.5-2.5 2.5S9 13.88 9 12.5 10.12 10 11.5 10 14 11.12 14 12.5z"/>
                        </svg>
                    </div> -->

                    <!-- Content -->
                    <!-- <h3 class="text-2xl font-bold mb-4 text-center text-indigo-300">Penguapan</h3>
                    <p class="text-slate-300 text-center leading-relaxed mb-6">
                        Cairan menguap dan meninggalkan zat terlarut, contohnya pembuatan garam dari air laut.
                    </p> -->

                    <!-- Bottom Accent -->
                    <!-- <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-indigo-400 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-b-2xl"></div> -->

                    <!-- Hover Number -->
                    <!-- <div class="absolute top-6 right-6 text-lg font-bold text-indigo-400/30 group-hover:text-indigo-400/60 transition-all duration-300">03</div>
                </div>
            </div>
        </div> -->

        <!-- CTA at the end of materi section -->
        <!-- <div class="mt-20 text-center" data-aos="fade-up" data-aos-delay="300">
            <p class="text-slate-300 mb-8">Ingin tahu lebih banyak tentang metode-metode ini?</p>
            <a href="{{ route('login.siswa') }}" class="group inline-flex items-center gap-2 px-10 py-4 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full font-bold text-slate-900 shadow-lg hover:shadow-cyan-500/50 hover:shadow-2xl transition-all duration-300 hover:scale-105">
                <i class="fas fa-play"></i>
                Jelajahi Semua Materi
            </a>
        </div>
    </div>
</section> -->


<!-- ================= ANIMATIONS & STYLES ================= -->
<style>
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-20px);
        }
    }

    .animate-float {
        animation: float 4s ease-in-out infinite;
    }

    @keyframes glow {
        0%, 100% {
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.3);
        }
        50% {
            box-shadow: 0 0 40px rgba(34, 197, 94, 0.6);
        }
    }

    .animate-glow {
        animation: glow 3s ease-in-out infinite;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-slide-in {
        animation: slideInUp 0.6s ease-out;
    }

    @keyframes pulse-fast {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }

    .animate-pulse-fast {
        animation: pulse-fast 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    @keyframes shimmer {
        0% {
            background-position: -1000px 0;
        }
        100% {
            background-position: 1000px 0;
        }
    }

    .shimmer-effect {
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        background-size: 1000px 100%;
        animation: shimmer 2s infinite;
    }

    /* Smooth scrollbar */
    ::-webkit-scrollbar {
        width: 10px;
    }

    ::-webkit-scrollbar-track {
        background: rgba(15, 23, 42, 0.2);
    }

    ::-webkit-scrollbar-thumb {
        background: rgba(34, 197, 94, 0.5);
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: rgba(34, 197, 94, 0.8);
    }
</style>

@endsection
