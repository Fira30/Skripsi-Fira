<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IPA | Siswa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --background: #ffffff;
            --headline: #00214d;
            --paragraph: #1b2d45;
            --button: #00ebc7;
            --button-text: #00214d;
            --stroke: #00214d;
            --secondary: #ff5470;
            --tertiary: #fde24f;
        }
        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .content-btn.active {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transform: scale(1.05);
        }
        .dropzone {
            width: 120px;
            height: 120px;
            border: 2px dashed var(--stroke);
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: white;
            border-radius: 8px;
        }

        .dragging {
            opacity: 0.5;
        }

        .correct {
            background-color: #00ebc7 !important;
        }

        .wrong {
            background-color: #ff5470 !important;
        }
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        img,
        video,
        iframe,
        svg {
            max-width: 100%;
            height: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .siswa-shell,
        .siswa-main,
        .siswa-content {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        .siswa-main {
            overflow-x: hidden;
        }

        .siswa-content {
            min-height: 100vh;
        }

        .siswa-content > *,
        .siswa-content .grid,
        .siswa-content .flex,
        .siswa-content form {
            min-width: 0;
        }

        .siswa-content > [class*="max-w-"],
        .siswa-content .max-w-4xl,
        .siswa-content .max-w-5xl {
            width: 100% !important;
            max-width: none !important;
        }

        .siswa-content > .w-\[95\%\] {
            width: 100% !important;
        }

        .siswa-content .overflow-x-auto,
        .siswa-content .table-responsive {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
        }

        .siswa-content input:not([type="checkbox"]):not([type="radio"]),
        .siswa-content select,
        .siswa-content textarea {
            width: 100%;
            max-width: 100%;
        }

        .siswa-content button,
        .siswa-content a {
            max-width: 100%;
        }

        .siswa-content h1,
        .siswa-content h2,
        .siswa-content h3 {
            line-height: 1.2;
        }

        @media (max-width: 640px) {
            .siswa-content {
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
            }

            .siswa-content .rounded-2xl {
                border-radius: 0.75rem;
            }
        }
        [x-cloak] {
            display: none !important;
        }
        body.materi-page {
            font-size: 0.92rem;
        }
        body.materi-page h1 {
            font-size: 1.45rem !important;
        }
        body.materi-page .text-2xl {
            font-size: 1.3rem !important;
        }
        body.materi-page .text-xl {
            font-size: 1.05rem !important;
        }
        body.materi-page .text-lg {
            font-size: 0.95rem !important;
        }
        body.materi-page .text-base {
            font-size: 0.85rem !important;
        }
        body.materi-page .text-sm {
            font-size: 0.78rem !important;
        }
        body.materi-page .text-xs {
            font-size: 0.70rem !important;
        }
        body.materi-page .p-6 {
            padding: 1rem !important;
        }
        body.materi-page .p-5 {
            padding: 0.9rem !important;
        }
        body.materi-page .p-4 {
            padding: 0.75rem !important;
        }
        body.materi-page .px-12 {
            padding-left: 1.5rem !important;
            padding-right: 1.5rem !important;
        }
        body.materi-page .py-4 {
            padding-top: 0.9rem !important;
            padding-bottom: 0.9rem !important;
        }
        body.materi-page .mb-6 {
            margin-bottom: 1rem !important;
        }
        body.materi-page .mb-8 {
            margin-bottom: 1.5rem !important;
        }
        body.materi-page .mb-3 {
            margin-bottom: 0.75rem !important;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-white to-sky-100 text-[var(--paragraph)] min-h-screen @if(request()->routeIs('materi.*') || request()->routeIs('materi2.*') || request()->routeIs('materi3.*')) materi-page @endif">
    
    <div class="siswa-shell min-h-screen"> {{-- Wrapper utama --}}
        {{-- Sidebar --}}
        @include('components.siswa.sidebar')

        {{-- Konten Utama --}}
        <div class="siswa-main w-full min-w-0 lg:pl-72">
            <div class="siswa-content w-full max-w-none p-3 sm:p-5 lg:p-6 bg-white bg-opacity-80">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        function toggleSidebar() {
            document.getElementById("sidebar").classList.toggle("hidden");
        }

        function toggleDropdown(dropdownId, iconId) {
            document.getElementById(dropdownId).classList.toggle("hidden");
            document.getElementById(iconId).classList.toggle("fa-chevron-down");
            document.getElementById(iconId).classList.toggle("fa-chevron-right");
        }
    </script>
</body>
</html>
