<div class="flex">
    <!-- Hamburger Button (Mobile Only) -->
    <button id="sidebarToggle" class="md:hidden fixed top-3 right-3 z-50 p-2 rounded-md bg-[var(--headline)] text-white shadow">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <!-- Sidebar -->
    <div id="sidebar" class="w-[85vw] max-w-xs md:w-64 bg-[var(--headline)] text-white p-4 sm:p-5 flex flex-col fixed md:fixed h-screen md:h-screen z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out overflow-y-auto md:left-0 md:top-0">
        <h2 class="text-xl sm:text-2xl font-bold mb-6 text-[var(--tertiary)]">Dashboard Guru</h2>
        <ul>
            <li class="mb-2">
                <a href="{{ route('dashboard.guru') }}" class="py-3 px-4 hover:bg-sky-700 rounded-lg transition-all duration-200 flex items-center {{ request()->routeIs('dashboard.guru') ? 'bg-sky-700 font-medium' : '' }}">
                    <i class="fas fa-home mr-3"></i>Beranda
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('data_siswa.index') }}" class="py-3 px-4 hover:bg-sky-700 rounded-lg transition-all duration-200 flex items-center {{ request()->routeIs('data_siswa.*') ? 'bg-sky-700 font-medium' : '' }}">
                    <i class="fas fa-users mr-3"></i>Data Siswa
                </a>
             <li class="mb-2">
                <div class="group relative">
                    <button class="dropdown-toggle w-full text-left py-3 px-4 hover:bg-sky-700 rounded-lg transition-all duration-200 flex items-center justify-between {{ (request()->routeIs('menanya.*') || request()->routeIs('komunikasi.*')) ? 'bg-sky-700 font-medium' : '' }}">
                        <div class="flex items-center">
                            <i class="fas fa-file-alt mr-3"></i>
                            <span>Lembar Kerja Siswa</span>
                        </div>
                        <svg class="h-4 w-4 transform transition-transform duration-200 {{ (request()->routeIs('menanya.*') || request()->routeIs('komunikasi.*')) ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul class="dropdown-menu ml-6 mt-2 space-y-1 {{ (request()->routeIs('menanya.*') || request()->routeIs('komunikasi.*')) ? '' : 'hidden' }}">
                        <li>
                            <a href="{{ route('menanya.index') }}" class="py-2 px-4 hover:bg-sky-700 rounded transition-all duration-200 flex items-center {{ request()->routeIs('menanya.*') ? 'bg-sky-700 font-medium' : '' }}">
                                <i class="fas fa-question mr-3"></i>Menanya
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('komunikasi.index') }}" class="py-2 px-4 hover:bg-sky-700 rounded transition-all duration-200 flex items-center {{ request()->routeIs('komunikasi.*') ? 'bg-sky-700 font-medium' : '' }}">
                                <i class="fas fa-bullhorn mr-3"></i>Mengkomunikasikan
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="mb-2">
                <a href="{{ route('kuis.index') }}" class="py-3 px-4 hover:bg-sky-700 rounded-lg transition-all duration-200 flex items-center {{ request()->routeIs('kuis.*') ? 'bg-sky-700 font-medium' : '' }}">
                    <i class="fas fa-question-circle mr-3"></i>Soal Latihan
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('nilai.index') }}" class="py-3 px-4 hover:bg-sky-700 rounded-lg transition-all duration-200 flex items-center {{ request()->routeIs('nilai.*') ? 'bg-sky-700 font-medium' : '' }}">
                    <i class="fas fa-chart-bar mr-3"></i>Nilai Siswa
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('kkm.index') }}" class="py-3 px-4 hover:bg-sky-700 rounded-lg transition-all duration-200 flex items-center {{ request()->routeIs('kkm.*') ? 'bg-sky-700 font-medium' : '' }}">
                    <i class="fas fa-cogs mr-3"></i>Setting KKM
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('feedback.guru.index') }}" class="py-3 px-4 hover:bg-sky-700 rounded-lg transition-all duration-200 flex items-center {{ request()->routeIs('feedback.guru.*') ? 'bg-sky-700 font-medium' : '' }}">
                    <i class="fas fa-comments mr-3"></i>
                    <span>Feedback Siswa</span>
                    @if(request()->routeIs('feedback.guru.*') || request()->routeIs('dashboard.guru'))
                        <span class="bg-red-500 text-white text-xs font-bold rounded-full px-2 py-1 ml-auto">{{ $total_feedback_todo }}</span>
                    @elseif(session('session_feedback_todo') == 0)
                    @elseif(session('session_feedback_todo'))
                        <span class="bg-red-500 text-white text-xs font-bold rounded-full px-2 py-1 ml-auto">{{ session('session_feedback_todo') }}</span>
                    @endif
                </a>
            </li>  
            <li class="mt-8">
                <a href="{{ route('logout.guru') }}" class="py-3 px-4 hover:bg-red-600 rounded-lg transition-all duration-200 flex items-center">
                    <i class="fas fa-sign-out-alt mr-3"></i>Logout
                </a>
            </li>
        </ul>
    </div>

     <!-- Overlay (Mobile Only) -->
    <div id="sidebarOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-30 md:hidden"></div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        // Initialize sidebar state based on screen size
        function initSidebar() {
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('-translate-x-full');
            } else {
                sidebar.classList.add('-translate-x-full');
            }
        }

        // Run on load
        initSidebar();

        // Toggle sidebar
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('-translate-x-full');
            sidebarOverlay.classList.toggle('hidden');
        });

        // Close sidebar when clicking overlay or outside
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            initSidebar();
        });

        // Dropdown toggle for Lembar Kerja Siswa
        const dropdownToggle = document.querySelector('.dropdown-toggle');
        const dropdownMenu = document.querySelector('.dropdown-menu');
        
        if (dropdownToggle && dropdownMenu) {
            dropdownToggle.addEventListener('click', function(e) {
                e.preventDefault();
                // Toggle the dropdown menu
                dropdownMenu.classList.toggle('hidden');
                
                // Rotate the arrow icon
                const arrowIcon = this.querySelector('svg');
                arrowIcon.classList.toggle('rotate-180');
            });
        }
    });
</script>

<style>
    /* ===============================
       WARNA SIDEBAR SISWA
    =============================== */
    :root {
        --sidebar-bg: #3f5f8a;     /* biru sidebar siswa */
        --sidebar-active: #ffa726; /* oranye aktif */
    }

    /* ===============================
       SIDEBAR UTAMA
    =============================== */
    #sidebar {
        background-color: var(--sidebar-bg) !important;
        box-shadow: none !important;
    }

    /* ===============================
       JUDUL SIDEBAR
    =============================== */
    #sidebar h2 {
        color: #ffffff !important;
        font-weight: 600;
    }

    /* ===============================
       MENU ITEM
    =============================== */
    #sidebar ul li a,
    #sidebar ul li button {
        color: #ffffff !important;
        border-radius: 10px;
        transition: none !important;
    }

    /* HILANGKAN HOVER SKY */
    #sidebar ul li a:hover,
    #sidebar ul li button:hover {
        background-color: transparent !important;
    }

    /* ===============================
       MENU AKTIF (bg-sky-700 → ORANYE)
    =============================== */
    #sidebar ul li a.bg-sky-700,
    #sidebar ul li button.bg-sky-700 {
        background-color: var(--sidebar-active) !important;
        color: #ffffff !important;
    }

    /* ===============================
       DROPDOWN MENU
    =============================== */
    .dropdown-menu li a {
        font-size: 14px;
        padding-left: 1.5rem;
    }

    .dropdown-menu li a.bg-sky-700 {
        background-color: var(--sidebar-active) !important;
    }

    /* ===============================
       ICON
    =============================== */
    #sidebar i,
    #sidebar svg {
        color: #ffffff !important;
    }

    /* ===============================
       LOGOUT
    =============================== */
    #sidebar ul li:last-child a:hover {
        background-color: #e53935 !important;
    }
</style>
