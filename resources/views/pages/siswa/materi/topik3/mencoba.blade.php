@extends('layouts.siswa')

@section('title', 'Siswa | Topik 3 | Mencoba')

@section('content')
<style>
    .word {
        cursor: pointer;
        padding: 0.45rem 0.9rem;
        border-radius: 0.6rem;
        font-weight: 600;
        background-color: #e0f2fe;
        transition: all 0.2s;
    }
    .word:hover {
        background-color: #bae6fd;
        transform: scale(1.05);
    }
    .selected {
        background-color: #bfdbfe;
        border: 2px solid #3b82f6;
    }
    .correct {
        background-color: #dcfce7;
        border-left: 6px solid #22c55e;
    }
    .incorrect {
        background-color: #fee2e2;
        border-left: 6px solid #ef4444;
    }
    .blank {
        min-width: 150px;
        display: inline-block;
        text-align: center;
        padding: 0.25rem 0.5rem;
        border-bottom: 2px dashed #64748b;
        font-weight: 700;
        color: #1e293b;
    }
    .feedback {
        margin-top: 0.75rem;
        font-weight: 700;
        font-size: 0.95rem;
        display: none;
    }
    .feedback.correct-text {
        color: #15803d;
    }
    .feedback.incorrect-text {
        color: #b91c1c;
    }
    .mix3d-stage {
        position: relative;
        width: 100%;
        height: clamp(420px, 54vw, 620px);
        min-height: 420px;
        overflow: hidden;
        background:
            linear-gradient(180deg, rgba(239, 246, 255, 0.95) 0%, rgba(236, 253, 245, 0.88) 62%, rgba(226, 232, 240, 0.95) 100%);
    }
    .mix3d-stage canvas {
        width: 100% !important;
        height: 100% !important;
        display: block;
    }
    .mix3d-loader {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        text-align: center;
        color: #334155;
        font-weight: 700;
        background: linear-gradient(135deg, #eff6ff, #ecfdf5);
    }
    .mix3d-step {
        border-left: 4px solid #cbd5e1;
        background-color: #f8fafc;
        transition: all 0.2s ease;
    }
    .mix3d-step.is-active {
        border-left-color: #2563eb;
        background-color: #eff6ff;
        color: #1e3a8a;
    }
    .mix3d-step.is-done {
        border-left-color: #10b981;
        background-color: #ecfdf5;
        color: #065f46;
    }
    .mix3d-button:disabled {
        cursor: not-allowed;
        opacity: 0.45;
        transform: none !important;
    }
    .usage-guide-callout {
        background: linear-gradient(135deg, #ecfeff 0%, #eff6ff 52%, #f0fdf4 100%);
    }
    .guide-target-active {
        position: relative;
        z-index: 80 !important;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.35), 0 18px 35px rgba(15, 23, 42, 0.22) !important;
    }
    .page-guide-backdrop {
        position: fixed;
        inset: 0;
        z-index: 70;
        background: rgba(15, 23, 42, 0.58);
        backdrop-filter: blur(2px);
    }
    .page-guide-card {
        position: fixed;
        z-index: 90;
        width: min(360px, calc(100vw - 2rem));
        border-radius: 0.9rem;
        background: #ffffff;
        box-shadow: 0 22px 50px rgba(15, 23, 42, 0.28);
        border: 1px solid #dbeafe;
        color: #1e293b;
    }
    .page-guide-card::before {
        content: "";
        position: absolute;
        top: -8px;
        left: 28px;
        width: 16px;
        height: 16px;
        background: #ffffff;
        border-left: 1px solid #dbeafe;
        border-top: 1px solid #dbeafe;
        transform: rotate(45deg);
    }
    .page-guide-card.is-above::before {
        top: auto;
        bottom: -8px;
        transform: rotate(225deg);
    }
    .page-guide-progress {
        height: 0.35rem;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
    }
    .page-guide-progress span {
        display: block;
        height: 100%;
        width: 0;
        background: linear-gradient(90deg, #2563eb, #10b981);
        transition: width 0.2s ease;
    }
    .page-guide-card button:disabled {
        cursor: not-allowed;
        opacity: 0.5;
    }
    @media (max-width: 640px) {
        .mix3d-stage {
            height: 460px;
            min-height: 460px;
        }
    }
</style>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" data-key="fosil_mencoba">

    <!-- 🔹 Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-lg p-1 sm:p-4 mb-4 text-white flex items-center gap-4">
        <img src="{{ asset('img/logo ayo mencoba.png') }}" alt="Logo Ayo Mencoba"
             class="w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-md bg-white p-1">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Ayo Mencoba</h1>
            <p class="text-sm sm:text-base text-green-100 mt-1">Topik: Metode Pemisahan Campuran</p>
        </div>
    </div>

    <!-- Informasi -->
    <div class="bg-white rounded-2xl shadow-lg p-1 sm:p-4 mb-4 border-l-4 border-purple-500">
        <div class="flex items-start gap-4">
            <div class="bg-purple-100 p-3 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800 mb-2">💡 Selamat Datang di Bagian Mencoba!</h2>
                <p class="text-gray-700 text-base mb-0">
                    Bagian mencoba yaitu siswa melakukan percobaan atau praktik langsung.
                </p>
            </div>
        </div>
    </div>

    <!-- Petunjuk -->
    <div id="activity-instructions" class="bg-white rounded-2xl shadow-lg p-1 sm:p-4 mb-4 border-l-4 border-blue-500">
        <h2 class="text-xl font-bold text-gray-800 mb-4">📌 Petunjuk Kegiatan Tugas</h2>
        <ul class="list-decimal list-inside space-y-2 text-gray-700">
            <li>Jalankan simulasi 3D sesuai urutan: air, gula, reset, lalu pasir.</li>
            <li>Bandingkan perbedaan zat yang larut dan zat yang mengendap.</li>
            <li>Bacalah setiap <b>kalimat rumpang</b> dengan cermat.</li>
            <li>Klik <b>satu jawaban</b> untuk melengkapi kalimat.</li>
            <li>Setelah semua kalimat terisi, klik tombol <b>"Cek Jawaban"</b>.</li>
            <li>Perhatikan umpan balik yang muncul, kemudian ulangi jika masih ada jawaban yang salah.</li>
        </ul>
    </div>

    <!-- Driver Panduan -->
    <div class="usage-guide-callout rounded-2xl shadow-md p-3 sm:p-4 mb-4 border-l-4 border-cyan-500">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex-1">
                <h2 class="text-lg font-bold text-gray-800 mb-1">Panduan Pemakaian</h2>
                <p class="text-sm sm:text-base text-gray-700 mb-0">
                    Gunakan panduan singkat ini untuk melihat urutan penggunaan simulasi dan cara menjawab tugas.
                </p>
            </div>
            <button
                id="start-page-guide"
                type="button"
                class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-600 hover:to-blue-700 text-white px-4 py-2.5 rounded-lg shadow font-semibold transition"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M12 21a9 9 0 100-18 9 9 0 000 18z" />
                </svg>
                Mulai Panduan
            </button>
        </div>
    </div>

    <!-- Simulasi 3D -->
    <section id="mix3d-section" class="bg-white rounded-2xl shadow-lg overflow-hidden mb-6 border border-slate-100">
        <div class="bg-gradient-to-r from-cyan-600 via-blue-600 to-emerald-600 p-3 sm:p-4 text-white">
            <h2 class="text-xl font-bold">Simulasi 3D: Larut dan Mengendap</h2>
            <p class="text-sm sm:text-base text-cyan-50 mt-1">
                Ikuti alur percobaan untuk membandingkan gula yang larut dan pasir yang mengendap di dalam air.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.35fr)_minmax(280px,0.65fr)]">
            <div id="mix3d-stage" class="mix3d-stage" aria-label="Simulasi 3D gelas berisi air">
                <div id="mix3d-loader" class="mix3d-loader">
                    Memuat simulasi 3D...
                </div>
            </div>

            <div class="p-4 sm:p-5 bg-slate-50 border-t lg:border-t-0 lg:border-l border-slate-200">
                <h3 class="text-lg font-bold text-gray-800 mb-3">Alur Percobaan</h3>

                <div class="space-y-2 text-sm font-semibold mb-4">
                    <div class="mix3d-step rounded-lg p-3 is-active" data-mix-step="water">1. Gelas berisi air</div>
                    <div class="mix3d-step rounded-lg p-3" data-mix-step="sugar">2. Gula dimasukkan lalu larut</div>
                    <div class="mix3d-step rounded-lg p-3" data-mix-step="reset">3. Gelas di-reset</div>
                    <div class="mix3d-step rounded-lg p-3" data-mix-step="sand">4. Pasir dimasukkan lalu mengendap</div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-3 mb-4">
                    <p class="text-xs uppercase font-bold text-slate-500 mb-1">Status</p>
                    <p id="mix3d-status" class="text-base font-semibold text-slate-800">
                        Gelas berisi air jernih. Mulai dengan memasukkan gula.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-2">
                    <button
                        id="mix3d-sugar"
                        type="button"
                        class="mix3d-button bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white px-4 py-3 rounded-lg shadow font-semibold transition"
                    >
                        Masukkan Gula
                    </button>
                    <button
                        id="mix3d-reset"
                        type="button"
                        class="mix3d-button bg-slate-600 hover:bg-slate-700 text-white px-4 py-3 rounded-lg shadow font-semibold transition"
                        disabled
                    >
                        Reset Gelas
                    </button>
                    <button
                        id="mix3d-sand"
                        type="button"
                        class="mix3d-button bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white px-4 py-3 rounded-lg shadow font-semibold transition"
                        disabled
                    >
                        Masukkan Pasir
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Kalimat 1 -->
<div class="bg-gradient-to-r from-green-50 to-teal-50 rounded-xl p-6 sentence" data-answer="evaporasi">
    <p class="text-lg font-semibold text-gray-800">
        1️⃣ Berdasarkan hasil simulasi, metode pemisahan yang tepat untuk memperoleh kembali gula dari campuran gula dan air adalah
        <span class="blank" data-blank>__________</span>.
    </p>

    <div class="flex gap-3 mt-4 flex-wrap">
        <span class="word" onclick="selectWord(this)">Penyaringan</span>
        <span class="word" onclick="selectWord(this)">Evaporasi</span>
        <span class="word" onclick="selectWord(this)">Dekantasi</span>
    </div>

    <div class="feedback"></div>
</div>

        <!-- Kalimat 2 -->
<div class="bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl p-6 sentence" data-answer="dekantasi">
    <p class="text-lg font-semibold text-gray-800">
        2️⃣ Berdasarkan hasil simulasi, metode pemisahan yang tepat untuk memisahkan pasir dari air adalah
        <span class="blank" data-blank>__________</span>.
    </p>

    <div class="flex gap-3 mt-4 flex-wrap">
        <span class="word" onclick="selectWord(this)">Evaporasi</span>
        <span class="word" onclick="selectWord(this)">Dekantasi</span>
        <span class="word" onclick="selectWord(this)">Distilasi</span>
    </div>

    <div class="feedback"></div>
</div>

        <!-- Kalimat 3 -->
<div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-6 sentence" data-answer="sifat campuran">
    <p class="text-lg font-semibold text-gray-800">
        3️⃣ Berdasarkan hasil simulasi, pemilihan metode pemisahan campuran ditentukan oleh
        <span class="blank" data-blank>__________</span>.
    </p>

    <div class="flex gap-3 mt-4 flex-wrap">
        <span class="word" onclick="selectWord(this)">Warna zat</span>
        <span class="word" onclick="selectWord(this)">Sifat Campuran</span>
        <span class="word" onclick="selectWord(this)">Bentuk wadah</span>
    </div>

    <div class="feedback"></div>
</div>

    </div>

    <!-- Tombol -->
    <div id="answer-actions" class="flex gap-4 mt-8 mb-10">
        <button id="check-answers-btn" onclick="checkAnswers()"
            class="px-6 py-2 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg shadow hover:scale-105 transition">
            ✅ Cek Jawaban
        </button>
        <button id="reset-answers-btn" onclick="resetAnswers()"
            class="px-6 py-2 bg-gray-400 text-white rounded-lg shadow hover:scale-105 transition">
            🔄 Reset
        </button>
    </div>

</div>

<script>
    (function initPageGuide() {
        const startButton = document.getElementById('start-page-guide');

        if (!startButton) {
            return;
        }

        const guideSteps = [
            {
                element: '#activity-instructions',
                title: 'Mulai dari petunjuk',
                description: 'Baca urutan kegiatan terlebih dahulu. Simulasi dipakai sebelum menjawab kalimat rumpang.'
            },
            {
                element: '#mix3d-stage',
                title: 'Amati gelas 3D',
                description: 'Di area ini kamu melihat gelas berisi air. Geser pada gambar 3D untuk melihat gelas dari sudut lain.'
            },
            {
                element: '#mix3d-sugar',
                title: 'Masukkan gula',
                description: 'Tekan tombol ini untuk melihat gula masuk ke air lalu larut menjadi partikel kecil.'
            },
            {
                element: '#mix3d-reset',
                title: 'Reset gelas',
                description: 'Setelah percobaan gula selesai, tekan reset agar gelas kembali berisi air jernih.'
            },
            {
                element: '#mix3d-sand',
                title: 'Masukkan pasir',
                description: 'Setelah reset, tekan tombol ini untuk melihat pasir masuk ke air dan mengendap di dasar gelas.'
            },
            {
                element: '#mix3d-status',
                title: 'Perhatikan status',
                description: 'Bagian status menjelaskan perubahan yang sedang terjadi pada setiap langkah percobaan.'
            },
            {
                element: '#sentence-task',
                title: 'Isi kalimat rumpang',
                description: 'Setelah mengamati simulasi, pilih kata yang paling tepat untuk melengkapi setiap kalimat.'
            },
            {
                element: '#answer-actions',
                title: 'Cek hasil tugas',
                description: 'Gunakan tombol Cek Jawaban untuk memeriksa pekerjaan. Tombol Reset mengosongkan pilihan.'
            }
        ];

        let activeIndex = 0;
        let backdrop = null;
        let guideCard = null;
        let activeElement = null;

        function createGuideElements() {
            if (backdrop && guideCard) {
                return;
            }

            backdrop = document.createElement('div');
            backdrop.className = 'page-guide-backdrop';

            guideCard = document.createElement('div');
            guideCard.className = 'page-guide-card';
            guideCard.setAttribute('role', 'dialog');
            guideCard.setAttribute('aria-modal', 'true');
            guideCard.innerHTML = `
                <div class="p-4">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div>
                            <p class="text-xs uppercase font-bold text-slate-500 mb-1" data-guide-count></p>
                            <h3 class="text-lg font-bold text-gray-800 mb-1" data-guide-title></h3>
                        </div>
                        <button type="button" data-guide-close class="text-slate-500 hover:text-slate-800 text-xl leading-none px-2" aria-label="Tutup panduan">&times;</button>
                    </div>
                    <p class="text-sm text-gray-700 mb-4" data-guide-description></p>
                    <div class="page-guide-progress mb-4"><span data-guide-progress></span></div>
                    <div class="flex items-center justify-between gap-2">
                        <button type="button" data-guide-prev class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-3 py-2 rounded-lg font-semibold transition">Kembali</button>
                        <button type="button" data-guide-next class="bg-gradient-to-r from-blue-500 to-emerald-500 hover:from-blue-600 hover:to-emerald-600 text-white px-4 py-2 rounded-lg font-semibold shadow transition">Lanjut</button>
                    </div>
                </div>
            `;

            guideCard.addEventListener('click', (event) => {
                const closeButton = event.target.closest('[data-guide-close]');
                const previousButton = event.target.closest('[data-guide-prev]');
                const nextButton = event.target.closest('[data-guide-next]');

                if (closeButton) {
                    closeGuide();
                }

                if (previousButton && activeIndex > 0) {
                    showStep(activeIndex - 1);
                }

                if (nextButton) {
                    if (activeIndex >= guideSteps.length - 1) {
                        closeGuide();
                        return;
                    }

                    showStep(activeIndex + 1);
                }
            });
        }

        function clearActiveTarget() {
            if (activeElement) {
                activeElement.classList.remove('guide-target-active');
                activeElement = null;
            }
        }

        function positionGuideCard(target) {
            if (!guideCard || !target) {
                return;
            }

            const rect = target.getBoundingClientRect();
            const cardRect = guideCard.getBoundingClientRect();
            const gap = 16;
            const canPlaceBelow = rect.bottom + cardRect.height + gap < window.innerHeight;
            const top = canPlaceBelow
                ? rect.bottom + gap
                : Math.max(gap, rect.top - cardRect.height - gap);
            const left = Math.min(
                Math.max(gap, rect.left + Math.min(28, Math.max(0, rect.width / 2 - 28))),
                window.innerWidth - cardRect.width - gap
            );

            guideCard.classList.toggle('is-above', !canPlaceBelow);
            guideCard.style.top = `${top}px`;
            guideCard.style.left = `${left}px`;
        }

        function showStep(index) {
            const step = guideSteps[index];
            const target = document.querySelector(step.element);

            if (!target) {
                return;
            }

            activeIndex = index;
            clearActiveTarget();
            activeElement = target;
            activeElement.classList.add('guide-target-active');
            target.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'center' });

            guideCard.querySelector('[data-guide-count]').textContent = `Langkah ${index + 1} dari ${guideSteps.length}`;
            guideCard.querySelector('[data-guide-title]').textContent = step.title;
            guideCard.querySelector('[data-guide-description]').textContent = step.description;
            guideCard.querySelector('[data-guide-progress]').style.width = `${((index + 1) / guideSteps.length) * 100}%`;
            guideCard.querySelector('[data-guide-prev]').disabled = index === 0;
            guideCard.querySelector('[data-guide-next]').textContent = index === guideSteps.length - 1 ? 'Selesai' : 'Lanjut';

            setTimeout(() => positionGuideCard(target), 260);
        }

        function openGuide() {
            createGuideElements();

            if (!document.body.contains(backdrop)) {
                document.body.appendChild(backdrop);
            }

            if (!document.body.contains(guideCard)) {
                document.body.appendChild(guideCard);
            }

            showStep(0);
        }

        function closeGuide() {
            clearActiveTarget();

            if (backdrop) {
                backdrop.remove();
            }

            if (guideCard) {
                guideCard.remove();
            }
        }

        startButton.addEventListener('click', openGuide);

        window.addEventListener('resize', () => {
            if (activeElement && guideCard && document.body.contains(guideCard)) {
                positionGuideCard(activeElement);
            }
        });

        window.addEventListener('scroll', () => {
            if (activeElement && guideCard && document.body.contains(guideCard)) {
                positionGuideCard(activeElement);
            }
        }, { passive: true });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && guideCard && document.body.contains(guideCard)) {
                closeGuide();
            }
        });
    })();
</script>

<script type="module">
    (async function initMixtureSimulation() {
        const mount = document.getElementById('mix3d-stage');
        const loader = document.getElementById('mix3d-loader');
        const statusText = document.getElementById('mix3d-status');
        const sugarButton = document.getElementById('mix3d-sugar');
        const resetButton = document.getElementById('mix3d-reset');
        const sandButton = document.getElementById('mix3d-sand');
        const stepNodes = Array.from(document.querySelectorAll('[data-mix-step]'));

        if (!mount || !loader || !statusText || !sugarButton || !resetButton || !sandButton) {
            return;
        }

        let THREE;

        try {
            THREE = await import('https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js');
        } catch (error) {
            loader.innerHTML = 'Simulasi 3D belum bisa dimuat. Pastikan perangkat terhubung ke internet, lalu muat ulang halaman.';
            return;
        }

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(42, 1, 0.1, 100);
        camera.position.set(0, 2.4, 6.4);
        camera.lookAt(0, -0.1, 0);

        const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, preserveDrawingBuffer: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.setClearColor(0x000000, 0);
        mount.appendChild(renderer.domElement);
        loader.remove();

        const world = new THREE.Group();
        world.rotation.set(-0.08, 0.36, 0);
        scene.add(world);

        scene.add(new THREE.AmbientLight(0xffffff, 0.78));

        const keyLight = new THREE.DirectionalLight(0xffffff, 1.1);
        keyLight.position.set(3, 5, 4);
        scene.add(keyLight);

        const fillLight = new THREE.PointLight(0x8bd8ff, 0.8, 9);
        fillLight.position.set(-3, 2.5, 3);
        scene.add(fillLight);

        const tableMaterial = new THREE.MeshStandardMaterial({ color: 0xd6e4ee, roughness: 0.75 });
        const table = new THREE.Mesh(new THREE.CylinderGeometry(2.25, 2.45, 0.16, 96), tableMaterial);
        table.position.y = -1.62;
        world.add(table);

        const glassMaterial = new THREE.MeshPhysicalMaterial({
            color: 0xdff7ff,
            transparent: true,
            opacity: 0.28,
            roughness: 0.05,
            metalness: 0,
            side: THREE.DoubleSide
        });
        const glass = new THREE.Mesh(new THREE.CylinderGeometry(1.22, 1.02, 2.8, 96, 1, true), glassMaterial);
        glass.position.y = -0.06;
        world.add(glass);

        const rimMaterial = new THREE.MeshStandardMaterial({
            color: 0xc7edf7,
            transparent: true,
            opacity: 0.72,
            roughness: 0.18
        });
        const topRim = new THREE.Mesh(new THREE.TorusGeometry(1.22, 0.035, 16, 96), rimMaterial);
        topRim.rotation.x = Math.PI / 2;
        topRim.position.y = 1.34;
        world.add(topRim);

        const bottomRim = topRim.clone();
        bottomRim.scale.set(0.84, 0.84, 0.84);
        bottomRim.position.y = -1.46;
        world.add(bottomRim);

        const base = new THREE.Mesh(new THREE.CylinderGeometry(0.88, 1.02, 0.08, 96), rimMaterial);
        base.position.y = -1.5;
        world.add(base);

        const waterClear = new THREE.Color(0x67d4f8);
        const waterSugar = new THREE.Color(0x8fe9ff);
        const waterSandy = new THREE.Color(0xaed7d0);
        const waterMaterial = new THREE.MeshPhysicalMaterial({
            color: waterClear,
            transparent: true,
            opacity: 0.48,
            roughness: 0.12,
            metalness: 0
        });
        const water = new THREE.Mesh(new THREE.CylinderGeometry(1.04, 0.9, 1.72, 96), waterMaterial);
        water.position.y = -0.48;
        world.add(water);

        const waterSurface = new THREE.Mesh(
            new THREE.CylinderGeometry(1.05, 1.05, 0.025, 96),
            new THREE.MeshStandardMaterial({
                color: 0xb8f2ff,
                transparent: true,
                opacity: 0.55,
                roughness: 0.08
            })
        );
        waterSurface.position.y = 0.39;
        world.add(waterSurface);

        const sugarMaterial = new THREE.MeshStandardMaterial({
            color: 0xffffff,
            roughness: 0.32,
            transparent: true,
            opacity: 1
        });
        const sugarCubes = [];
        const cubeStarts = [
            [-0.48, 2.65, -0.06],
            [-0.14, 2.92, 0.12],
            [0.22, 2.72, -0.08],
            [0.46, 2.98, 0.08],
            [-0.3, 3.18, 0.18],
            [0.08, 3.28, -0.16]
        ];

        cubeStarts.forEach((point, index) => {
            const cube = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.22, 0.22), sugarMaterial.clone());
            cube.position.set(point[0], point[1], point[2]);
            cube.rotation.set(index * 0.7, index * 0.4, index * 0.2);
            cube.visible = false;
            cube.userData.start = new THREE.Vector3(point[0], point[1], point[2]);
            cube.userData.target = new THREE.Vector3(point[0] * 0.55, -0.04 + (index % 2) * 0.12, point[2] * 0.55);
            sugarCubes.push(cube);
            world.add(cube);
        });

        const sugarParticleMaterial = new THREE.MeshStandardMaterial({
            color: 0xf8fafc,
            transparent: true,
            opacity: 0.72,
            roughness: 0.2
        });
        const sugarParticles = [];

        for (let index = 0; index < 34; index++) {
            const particle = new THREE.Mesh(new THREE.SphereGeometry(0.025, 12, 8), sugarParticleMaterial.clone());
            const angle = index * 0.86;
            const radius = 0.18 + (index % 9) * 0.075;
            particle.userData.base = new THREE.Vector3(Math.cos(angle) * radius, -0.12 + (index % 7) * 0.08, Math.sin(angle) * radius);
            particle.visible = false;
            sugarParticles.push(particle);
            world.add(particle);
        }

        const sandMaterial = new THREE.MeshStandardMaterial({ color: 0xcaa05b, roughness: 0.82 });
        const sandGrains = [];

        for (let index = 0; index < 72; index++) {
            const grain = new THREE.Mesh(new THREE.SphereGeometry(0.035 + (index % 4) * 0.006, 10, 8), sandMaterial);
            const angle = index * 1.37;
            const radius = (index % 12) * 0.055;
            const targetY = -1.26 + (index % 5) * 0.035;
            grain.userData.start = new THREE.Vector3(Math.cos(angle) * 0.46, 2.72 + (index % 8) * 0.08, Math.sin(angle) * 0.32);
            grain.userData.target = new THREE.Vector3(Math.cos(angle) * radius, targetY, Math.sin(angle) * radius * 0.78);
            grain.position.copy(grain.userData.start);
            grain.visible = false;
            sandGrains.push(grain);
            world.add(grain);
        }

        const sandBed = new THREE.Mesh(
            new THREE.CylinderGeometry(0.62, 0.76, 0.1, 72),
            new THREE.MeshStandardMaterial({ color: 0xb88c45, roughness: 0.9 })
        );
        sandBed.position.y = -1.31;
        sandBed.visible = false;
        world.add(sandBed);

        let stage = 'water';
        let stageStart = performance.now();
        let targetRotationX = -0.08;
        let targetRotationY = 0.36;
        let isDragging = false;
        let lastPointer = { x: 0, y: 0 };

        const messages = {
            water: 'Gelas berisi air jernih. Mulai dengan memasukkan gula.',
            sugar: 'Gula masuk ke air, terurai menjadi partikel kecil, lalu larut dalam larutan.',
            reset: 'Gelas sudah di-reset. Air kembali jernih dan siap untuk percobaan pasir.',
            sand: 'Pasir masuk ke air, tidak larut, lalu mengendap di dasar gelas.'
        };

        const stageOrder = ['water', 'sugar', 'reset', 'sand'];

        function clamp(value, min, max) {
            return Math.max(min, Math.min(max, value));
        }

        function easeOut(value) {
            return 1 - Math.pow(1 - clamp(value, 0, 1), 3);
        }

        function resizeRenderer() {
            const width = Math.max(1, mount.clientWidth);
            const height = Math.max(1, mount.clientHeight);
            camera.aspect = width / height;
            camera.updateProjectionMatrix();
            renderer.setSize(width, height, false);
        }

        function updateSteps(nextStage) {
            const activeIndex = stageOrder.indexOf(nextStage);

            stepNodes.forEach((node) => {
                const nodeIndex = stageOrder.indexOf(node.dataset.mixStep);
                node.classList.toggle('is-active', nodeIndex === activeIndex);
                node.classList.toggle('is-done', nodeIndex < activeIndex);
            });
        }

        function updateControls() {
            statusText.textContent = messages[stage];
            updateSteps(stage);

            sugarButton.disabled = stage !== 'water';
            resetButton.disabled = !(stage === 'sugar' || stage === 'sand');
            sandButton.disabled = stage !== 'reset';
            resetButton.textContent = stage === 'sand' ? 'Ulang dari Awal' : 'Reset Gelas';
        }

        function setStage(nextStage) {
            stage = nextStage;
            stageStart = performance.now();
            updateControls();
        }

        function clearObjects() {
            waterMaterial.color.copy(waterClear);
            waterSurface.material.color.set(0xb8f2ff);
            sugarCubes.forEach((cube) => {
                cube.visible = false;
                cube.material.opacity = 1;
                cube.scale.setScalar(1);
                cube.position.copy(cube.userData.start);
            });
            sugarParticles.forEach((particle) => {
                particle.visible = false;
                particle.material.opacity = 0.72;
                particle.position.copy(particle.userData.base);
            });
            sandGrains.forEach((grain) => {
                grain.visible = false;
                grain.position.copy(grain.userData.start);
            });
            sandBed.visible = false;
        }

        function startSugar() {
            clearObjects();
            sugarCubes.forEach((cube) => {
                cube.visible = true;
            });
            sugarParticles.forEach((particle) => {
                particle.visible = true;
                particle.material.opacity = 0;
            });
            setStage('sugar');
        }

        function resetAfterSugar() {
            clearObjects();
            setStage('reset');
        }

        function startSand() {
            clearObjects();
            sandGrains.forEach((grain) => {
                grain.visible = true;
            });
            sandBed.visible = true;
            sandBed.scale.set(0.2, 0.18, 0.2);
            setStage('sand');
        }

        function resetAll() {
            clearObjects();
            setStage('water');
        }

        function animateSugar(now, elapsed) {
            const dropProgress = easeOut(elapsed / 1.35);
            const dissolveProgress = clamp((elapsed - 1.05) / 1.55, 0, 1);

            waterMaterial.color.copy(waterClear).lerp(waterSugar, clamp(elapsed / 2.1, 0, 1));
            waterSurface.material.color.set(0xd4fbff);

            sugarCubes.forEach((cube, index) => {
                cube.position.lerpVectors(cube.userData.start, cube.userData.target, dropProgress);
                cube.rotation.x += 0.012 + index * 0.001;
                cube.rotation.y += 0.018;
                cube.scale.setScalar(Math.max(0.04, 1 - dissolveProgress * 0.96));
                cube.material.opacity = 1 - dissolveProgress;
                cube.visible = dissolveProgress < 0.98;
            });

            sugarParticles.forEach((particle, index) => {
                const appear = clamp((elapsed - 0.75 - index * 0.01) / 0.8, 0, 1);
                const fade = clamp((elapsed - 2.0) / 1.3, 0, 1);
                const base = particle.userData.base;
                particle.position.x = base.x + Math.sin(now * 0.0024 + index) * 0.075;
                particle.position.y = base.y + Math.sin(now * 0.002 + index * 0.7) * 0.055;
                particle.position.z = base.z + Math.cos(now * 0.0022 + index) * 0.075;
                particle.material.opacity = appear * (1 - fade) * 0.8;
                particle.visible = particle.material.opacity > 0.03;
            });
        }

        function animateSand(elapsed) {
            const cloudProgress = clamp(elapsed / 1.8, 0, 1);
            waterMaterial.color.copy(waterClear).lerp(waterSandy, cloudProgress * 0.62);
            waterSurface.material.color.set(0xc7ebe2);
            sandBed.scale.setScalar(0.2 + easeOut(clamp((elapsed - 1.25) / 1.1, 0, 1)) * 0.8);

            sandGrains.forEach((grain, index) => {
                const localProgress = easeOut((elapsed - index * 0.012) / 1.65);
                grain.position.lerpVectors(grain.userData.start, grain.userData.target, localProgress);

                if (localProgress < 1) {
                    grain.position.x += Math.sin(elapsed * 5 + index) * 0.012;
                    grain.position.z += Math.cos(elapsed * 4.6 + index) * 0.012;
                }
            });
        }

        function render(now) {
            const elapsed = (now - stageStart) / 1000;

            world.rotation.x += (targetRotationX - world.rotation.x) * 0.08;
            world.rotation.y += (targetRotationY - world.rotation.y) * 0.08;
            waterSurface.rotation.y += 0.004;

            if (stage === 'sugar') {
                animateSugar(now, elapsed);
            }

            if (stage === 'sand') {
                animateSand(elapsed);
            }

            renderer.render(scene, camera);
            requestAnimationFrame(render);
        }

        mount.addEventListener('pointerdown', (event) => {
            isDragging = true;
            lastPointer = { x: event.clientX, y: event.clientY };
            mount.setPointerCapture(event.pointerId);
        });

        mount.addEventListener('pointermove', (event) => {
            if (!isDragging) {
                return;
            }

            const deltaX = event.clientX - lastPointer.x;
            const deltaY = event.clientY - lastPointer.y;
            targetRotationY += deltaX * 0.007;
            targetRotationX = clamp(targetRotationX + deltaY * 0.004, -0.55, 0.22);
            lastPointer = { x: event.clientX, y: event.clientY };
        });

        mount.addEventListener('pointerup', () => {
            isDragging = false;
        });

        mount.addEventListener('pointercancel', () => {
            isDragging = false;
        });

        sugarButton.addEventListener('click', startSugar);
        resetButton.addEventListener('click', () => {
            if (stage === 'sugar') {
                resetAfterSugar();
                return;
            }

            resetAll();
        });
        sandButton.addEventListener('click', startSand);

        resizeRenderer();
        window.addEventListener('resize', resizeRenderer);
        updateControls();
        requestAnimationFrame(render);
    })();
</script>

<script>
    function selectWord(word) {
        const sentence = word.closest('.sentence');
        sentence.querySelectorAll('.word').forEach(w => w.classList.remove('selected'));
        word.classList.add('selected');
        sentence.querySelector('[data-blank]').innerText = word.innerText;
        sentence.setAttribute('data-selected', word.innerText.toLowerCase());
    }

    function checkAnswers() {
        document.querySelectorAll('.sentence').forEach(sentence => {
            const selected = sentence.getAttribute('data-selected');
            const answer = sentence.getAttribute('data-answer');
            const feedback = sentence.querySelector('.feedback');

            feedback.style.display = 'block';

            if (selected === answer) {
                sentence.classList.add('correct');
                sentence.classList.remove('incorrect');
                feedback.className = 'feedback correct-text';
                feedback.innerHTML = '✅ Jawaban BENAR! Metode yang dipilih sudah tepat.';
            } else {
                sentence.classList.add('incorrect');
                sentence.classList.remove('correct');
                feedback.className = 'feedback incorrect-text';
                feedback.innerHTML = '❌ Jawaban belum tepat. Coba perhatikan kembali materi.';
            }
        });
    }

    function resetAnswers() {
        document.querySelectorAll('.sentence').forEach(sentence => {
            sentence.classList.remove('correct', 'incorrect');
            sentence.removeAttribute('data-selected');
            sentence.querySelector('[data-blank]').innerText = '__________';
            sentence.querySelector('.feedback').style.display = 'none';
            sentence.querySelectorAll('.word').forEach(w => w.classList.remove('selected'));
        });
    }
</script>
@endsection


