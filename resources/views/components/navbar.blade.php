<!-- Navbar -->
<nav class="bg-[var(--headline)] px-4 sm:px-6 lg:px-8 py-4 text-white flex justify-between items-center shadow-lg top-0 left-0 w-full z-50 fixed">
    <!-- Logo -->
    <div class="text-xl sm:text-2xl font-bold flex items-center space-x-2">
        <a href="{{ route('home.index') }}" class="flex items-center space-x-2">
            <span class="text-white">IPA</span>
        </a>
    </div>

    <!-- Hamburger Button (Mobile Only) -->
    <button id="menu-btn" class="md:hidden text-2xl focus:outline-none z-50 p-1">
        ☰
    </button>

    <!-- Navigation Menu -->
    <ul id="menu" class="absolute top-full left-0 w-full bg-[var(--headline)] md:static md:flex md:items-center md:space-x-6 md:w-auto hidden flex-col md:flex-row transition-all duration-300 ease-in-out max-h-[80vh] overflow-y-auto">
        <!-- Beranda -->
        <li>
            <a href="{{ route('home.index') }}" class="flex items-center space-x-2 py-3 px-5 md:py-2 md:px-3 hover:bg-blue-600 md:hover:bg-transparent rounded-md transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="fill-white">
                    <path d="M12.71 2.29a1 1 0 0 0-1.42 0l-9 9a1 1 0 0 0 0 1.42A1 1 0 0 0 3 13h1v7a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7h1a1 1 0 0 0 1-1 1 1 0 0 0-.29-.71zM6 20v-9.59l6-6 6 6V20z"/>
                </svg>
                <span>Beranda</span>
            </a>
        </li>

        <!-- Capaian Belajar -->
        <!-- <li>
            <a href="{{ route('cabel.index') }}" class="flex items-center space-x-2 py-4 px-6 md:py-2 md:px-3 hover:bg-blue-600 md:hover:bg-transparent rounded-md transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="fill-white">
                    <path d="M20 3H4c-1.103 0-2 .897-2 2v14c0 1.103.897 2 2 2h16c1.103 0 2-.897 2-2V5c0-1.103-.897-2-2-2zM4 19V5h7v14H4zm9 0V5h7l.001 14H13z"/>
                    <path d="M15 7h3v2h-3zm0 4h3v2h-3z"/>
                </svg>
                <span>Capaian Belajar</span>
            </a>
        </li> -->

        <!-- Tentang -->
        <li>
            <a href="{{ route('tentang.index') }}" class="flex items-center space-x-2 py-3 px-5 md:py-2 md:px-3 hover:bg-blue-600 md:hover:bg-transparent rounded-md transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="fill-white">
                    <path d="M12 2C6.486 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.514 2 12 2zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8z"/>
                    <path d="M11 11h2v6h-2zm0-4h2v2h-2z"/>
                </svg>
                <span>Tentang</span>
            </a>
        </li> 

        <!-- Login Guru -->
        <li>
            <a href="{{ route('login.guru') }}" class="flex items-center space-x-4 py-3 px-5 md:py-2 md:px-3 hover:bg-blue-600 md:hover:bg-transparent rounded-md transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="fill-white">
                    <path d="M21 8c-.202 0-4.85.029-9 2.008C7.85 8.029 3.202 8 3 8a1 1 0 0 0-1 1v9.883a1 1 0 0 0 .305.719c.195.188.48.305.729.28l.127-.001c.683 0 4.296.098 8.416 2.025.016.008.034.005.05.011.119.049.244.083.373.083s.254-.034.374-.083c.016-.006.034-.003.05-.011 4.12-1.928 7.733-2.025 8.416-2.025l.127.001c.238.025.533-.092.729-.28.194-.189.304-.449.304-.719V9a1 1 0 0 0-1-1zM4 10.049c1.485.111 4.381.48 7 1.692v7.742c-3-1.175-5.59-1.494-7-1.576v-7.858zm16 7.858c-1.41.082-4 .401-7 1.576v-7.742c2.619-1.212 5.515-1.581 7-1.692v7.858z"/>
                    <circle cx="12" cy="5" r="3"/>
                </svg>
                <span>Login Guru</span>
            </a>
        </li>
    </ul>
</nav>

<!-- Script Responsif Menu -->
<script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('menu');

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });

    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target) && !btn.contains(event.target) && window.innerWidth < 768) {
            menu.classList.add('hidden');
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            menu.classList.remove('hidden');
        } else {
            menu.classList.add('hidden');
        }
    });
</script>
