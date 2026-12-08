<div>
    <!-- Toggle Button (Mobile) -->
    <button id="sidebarToggle"
        class="lg:hidden fixed top-3 right-3 z-50 p-2 rounded-md bg-[#416191] text-white shadow">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16" />
            </svg>
    </button>

    <!-- SIDEBAR -->
    <div id="sidebar"
         class="w-[85vw] max-w-xs lg:w-72 bg-[#416191] text-white p-4 sm:p-6 flex flex-col fixed top-0 left-0 z-40
               -translate-x-full lg:translate-x-0 transition-transform duration-300 overflow-y-auto
             h-screen"
        style="--secondary:#ff9e1f;"
        x-data="{ 
            activeTopik: null,
            init() {
                const url = window.location.href;
                if (url.includes('materi3')) {
                    this.activeTopik = 'materi3';
                } else if (url.includes('materi2')) {
                    this.activeTopik = 'materi2';
                } else if (url.includes('materi')) {
                    this.activeTopik = 'materi';
                }
            }
        }"
        x-init="init()">

        <h2 class="text-xl sm:text-2xl font-semibold mb-6 sm:mb-8 text-center">
            Dashboard Siswa
        </h2>

        <ul class="space-y-2">

            <!-- Beranda -->
            <li>
                <a href="{{ route('dashboard.siswa') }}"
                    class="flex items-center py-3 px-4 rounded-lg transition-all
                    {{ request()->routeIs('dashboard.siswa')
                        ? 'bg-[var(--secondary)] font-semibold'
                        : 'hover:bg-[var(--secondary)] font-medium' }}">
                    <i class="fas fa-home mr-3 text-lg"></i>
                    Beranda
                </a>
            </li>

            <!-- Notifikasi -->
            <!-- <li class="relative" x-data="{ open:false }" @click.outside="open=false">
                <button @click="open=!open"
                    class="w-full flex items-center py-3 px-4 rounded-lg transition-all hover:bg-[var(--secondary)]">
                    <i class="fas fa-bell mr-3 text-lg"></i>
                    Notifikasi
                    @if ($jumlah_feedback > 0)
                        <span
                            class="ml-auto bg-red-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">
                            {{ $jumlah_feedback }}
                        </span>
                    @endif
                </button>

                <div x-show="open" x-transition
                    class="absolute left-0 right-0 mt-1 ml-4 bg-white rounded-md shadow z-10">
                    <div class="p-3 text-sm text-gray-700 text-center font-semibold">
                        @if ($jumlah_feedback > 0)
                            <a href="{{ route('feedback.index') }}" class="text-blue-500 hover:underline">
                                Ada feedback dari guru, cek sekarang!
                            </a>
                        @else
                            Belum ada feedback terbaru
                        @endif
                    </div>
                </div>
            </li> -->

            @php
                $materi = [
                    [
                        'icon' => 'fas fa-flask',
                        'judul' => 'Campuran di Sekitar Kita',
                        'key' => 'materi',
                        'routes' => [
                            'Pendahuluan' => route('materi.pendahuluan'),
                            'Ayo Mengamati' => route('materi.mengamati'),
                            'Ayo Menanya' => route('materi.menanya'),
                            'Ayo Mencoba' => route('materi.mencoba'),
                            'Ayo Menalar' => route('materi.menalar'),
                            'Ayo Mengkomunikasikan' => route('materi.mengkomunikasikan'),
                            'Kuis' => route('materi.petunjuk_kuis'),
                        ]
                    ],
                    [
                        'icon' => 'fas fa-divide',
                        'judul' => 'Pembagian Campuran',
                        'key' => 'materi2',
                        'routes' => [
                            'Ayo Mengamati' => route('materi2.mengamati'),
                            'Ayo Menanya' => route('materi2.menanya'),
                            'Ayo Mencoba' => route('materi2.mencoba'),
                            'Ayo Menalar' => route('materi2.menalar'),
                            'Ayo Mengkomunikasikan' => route('materi2.mengkomunikasikan'),
                            'Kuis' => route('materi2.petunjuk_kuis'),
                        ]
                    ],
                    [
                        'icon' => 'fas fa-filter',
                        'judul' => 'Metode Pemisahan Campuran',
                        'key' => 'materi3',
                        'routes' => [
                            'Ayo Mengamati' => route('materi3.mengamati'),
                            'Ayo Menanya' => route('materi3.menanya'),
                            'Ayo Mencoba' => route('materi3.mencoba'),
                            'Ayo Menalar' => route('materi3.menalar'),
                            'Ayo Mengkomunikasikan' => route('materi3.mengkomunikasikan'),
                            'Kuis' => route('materi3.petunjuk_kuis'),
                        ]
                    ],
                ];
                
                // Function to check if a route contains the key
                $isTopikActive = function($key) {
                    $url = request()->url();
                    if ($key === 'materi' && strpos($url, 'materi2') === false && strpos($url, 'materi3') === false) {
                        return strpos($url, 'materi') !== false;
                    }
                    return strpos($url, $key) !== false;
                };
                
                // Determine active topik based on URL
                $activeTopik = null;
                foreach ($materi as $data) {
                    if ($isTopikActive($data['key'])) {
                        $activeTopik = $data['key'];
                        break;
                    }
                }
            @endphp

            @foreach ($materi as $data)
                <li>
                    <button
                        @click="activeTopik === '{{ $data['key'] }}' ? activeTopik = null : activeTopik = '{{ $data['key'] }}'"
                        class="w-full flex items-center justify-between py-3 px-4 rounded-lg
                               transition-all hover:bg-[var(--secondary)] text-left"
                        :class="activeTopik === '{{ $data['key'] }}' ? 'bg-[var(--secondary)] font-semibold' : 'font-medium'">

                        <span class="flex items-center text-left">
                            <i class="{{ $data['icon'] }} mr-3 text-lg flex-shrink-0"></i>
                            <span class="leading-snug">
                                {{ $data['judul'] }}
                            </span>
                        </span>

                        <i :class="activeTopik === '{{ $data['key'] }}' ? 'fa-chevron-down' : 'fa-chevron-right'"
                           class="fas text-sm ml-2 flex-shrink-0"></i>
                    </button>

                    <ul x-show="activeTopik === '{{ $data['key'] }}'" x-transition class="mt-1 space-y-1">
                        @foreach ($data['routes'] as $label => $link)
                            <li>
                                <a href="{{ $link }}"
                                    class="flex items-center py-2.5 px-6 pl-14 rounded-lg transition-all
                                    {{ request()->url() == $link
                                        ? 'bg-[var(--secondary)] font-semibold'
                                        : 'hover:bg-[var(--secondary)] font-medium' }}">
                                    {{ $label }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endforeach

            <!-- Evaluasi -->
            <li>
                <a href="{{ route('evaluasi.index') }}"
                    class="flex items-center py-3 px-4 rounded-lg transition-all hover:bg-[var(--secondary)]">
                    <i class="fas fa-clipboard-check mr-3 text-lg"></i>
                    Evaluasi
                </a>
            </li> 

            <!-- Umpan Balik -->
            <li>
                <a href="{{ route('feedback.index') }}"
                    class="flex items-center py-3 px-4 rounded-lg transition-all hover:bg-[var(--secondary)]">
                    <i class="fas fa-comment-dots mr-3 text-lg"></i>
                    Umpan Balik
                </a> 
            </li> 

            <!-- Logout (OREN) -->
            <li class="mt-6">
                <a href="{{ route('logout.siswa') }}"
                    class="flex items-center py-3 px-4 rounded-lg transition-all hover:bg-[var(--secondary)] font-semibold">
                    <i class="fas fa-sign-out-alt mr-3 text-lg"></i>
                    Logout
                </a>
            </li>

        </ul>

        <div class="mt-auto pt-6 text-center text-xs text-white/60">
            © 2025 IPA Learning
        </div>
    </div>

    <!-- Overlay -->
    <div id="sidebarOverlay"
        class="hidden fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');

        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        });
 
        overlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        });
    });
</script>
