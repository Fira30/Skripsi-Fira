<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IPA')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --background: #ffffff;
            --headline: #00214d;
            --paragraph: #5789c9ff;
            --button: #00ebc7;
            --button-text: #00214d;
            --stroke: #00214d;
            --secondary: #ff5470;
            --tertiary: #fde24f;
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

        .auth-content {
            width: min(100%, 72rem);
            min-width: 0;
        }

        .auth-content > *,
        .auth-content .grid,
        .auth-content .flex,
        .auth-content form {
            min-width: 0;
        }

        .auth-content input:not([type="checkbox"]):not([type="radio"]),
        .auth-content select,
        .auth-content textarea {
            max-width: 100%;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-[#416191ff] via-[#005f99] to-[#00bcd4] text-[var(--paragraph)] flex items-center justify-center min-h-screen p-4 sm:p-6">

<main class="auth-content">
    @yield('content')
</main>

@if(session('success'))
    <script>
        Swal.fire({
            title: 'Selamat!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonText: 'OK'
        });
    </script>
    @endif
</body>
</html>
