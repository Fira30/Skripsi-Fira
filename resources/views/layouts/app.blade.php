<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IPA')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --background: #ffffff;
            --headline: #416191ff;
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
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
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

        .public-main {
            width: 100%;
            max-width: 100vw;
            min-width: 0;
            overflow-x: hidden;
        }

        .public-main > *,
        .public-main .grid,
        .public-main .flex {
            min-width: 0;
        }

        .public-main > [class*="max-w-"] {
            width: 100% !important;
            max-width: none !important;
        }

        .public-main .overflow-x-auto,
        .public-main .table-responsive {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
        }

        .public-main input:not([type="checkbox"]):not([type="radio"]),
        .public-main select,
        .public-main textarea {
            max-width: 100%;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-white to-sky-100 text-[var(--paragraph)] min-h-screen">

    @include('components.navbar')

    <main class="public-main pt-24 px-3 sm:px-5 lg:px-6">
        @yield('content')
    </main>

    @include('components.footer')

</body>
</html>
