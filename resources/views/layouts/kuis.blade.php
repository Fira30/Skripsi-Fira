<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IPA | Siswa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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

        /* Hide sidebar during quiz to minimize distractions */
        #sidebar {
            display: none !important;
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

        .kuis-shell,
        .kuis-main {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        .kuis-main {
            overflow-x: hidden;
        }

        .kuis-main > *,
        .kuis-main .grid,
        .kuis-main .flex,
        .kuis-main form {
            min-width: 0;
        }

        .kuis-main input:not([type="checkbox"]):not([type="radio"]),
        .kuis-main select,
        .kuis-main textarea {
            max-width: 100%;
        }

        .kuis-main .overflow-x-auto,
        .kuis-main .table-responsive {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-white to-sky-100 text-[var(--paragraph)] min-h-screen">
    
    <div class="kuis-shell flex min-h-screen"> {{-- Tambahkan wrapper flex --}}
        {{-- Sidebar - Hidden during quiz for focus --}}
        @include('components.siswa.sidebar')

        {{-- Konten Utama --}}
        <div class="kuis-main flex animate-fadeIn w-full bg-white">
            @yield('content')    
        </div>
    </div>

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
