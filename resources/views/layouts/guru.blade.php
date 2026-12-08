<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IPA | Guru')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
<link href="https://cdn.datatables.net/v/dt/jq-3.7.0/jszip-3.10.1/dt-2.2.2/b-3.2.3/b-html5-3.2.3/b-print-3.2.3/datatables.min.css" rel="stylesheet" integrity="sha384-iCPrgb5PdTs2AXtnaFYucDuvPvProGLRbHVxDnp29C1jAussMu3J+kgyFtRw8P4w" crossorigin="anonymous">
 
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js" integrity="sha384-VFQrHzqBh5qiJIU0uGU5CIW3+OWpdGGJM9LBnGbuIH2mkICcFZ7lPd/AAtI7SNf7" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js" integrity="sha384-/RlQG9uf0M2vcTw3CX7fbqgbj/h8wKxw7C3zu9/GxcBPRKOEcESxaxufwRXqzq6n" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/v/dt/jq-3.7.0/jszip-3.10.1/dt-2.2.2/b-3.2.3/b-html5-3.2.3/b-print-3.2.3/datatables.min.js" integrity="sha384-eOYDlcKEwq15YZP1Yrt5dfyiXpKFIK1J/voaiw4hXZKJoUDXC3YEzZUOrDZ4+mRm" crossorigin="anonymous"></script>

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

        body {
            margin: 0;
        }

        img,
        video,
        iframe,
        svg {
            max-width: 100%;
            height: auto;
        }

        table {
            border-collapse: collapse;
        }

        .guru-main {
            width: 100%;
            max-width: 100vw;
            min-width: 0;
            overflow-x: hidden;
        }

        @media (min-width: 768px) {
            .guru-main {
                width: calc(100% - 16rem);
                max-width: calc(100vw - 16rem);
            }
        }

        .guru-content {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        .guru-content > *,
        .guru-content .grid,
        .guru-content .flex,
        .guru-content form {
            min-width: 0;
        }

        .guru-content > [class*="max-w-"],
        .guru-content > div > [class*="max-w-screen"] {
            width: 100% !important;
            max-width: none !important;
        }

        .guru-content .overflow-x-auto {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
        }

        .guru-content input:not([type="checkbox"]):not([type="radio"]),
        .guru-content select,
        .guru-content textarea {
            max-width: 100%;
        }

        .guru-content button,
        .guru-content a {
            max-width: 100%;
        }

        .guru-content h1,
        .guru-content h2,
        .guru-content h3 {
            line-height: 1.2;
        }

        .dataTables_wrapper,
        .dt-container,
        .dataTables_scroll,
        .dt-scroll,
        .dt-scroll-body {
            width: 100%;
            max-width: 100%;
        }

        .dataTables_scrollHeadInner,
        .dataTables_scrollHeadInner table,
        .dt-scroll-headInner,
        .dt-scroll-headInner table,
        table.dataTable {
            width: 100% !important;
        }

        table.dataTable {
            margin: 0 !important;
        }

        .dt-layout-row,
        .dataTables_wrapper .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem 1rem;
            width: 100%;
            margin: 0 0 0.75rem;
        }

        .dt-layout-row:last-child,
        .dataTables_wrapper .row:last-child {
            margin-top: 0.75rem;
            margin-bottom: 0;
        }

        .dt-layout-cell,
        .dataTables_length,
        .dataTables_filter,
        .dataTables_info,
        .dataTables_paginate {
            min-width: 0;
        }

        .dt-buttons,
        .dataTables_wrapper .dt-buttons {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        button.dt-button,
        div.dt-button,
        a.dt-button,
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 0.5rem !important;
            padding: 0.5rem 0.85rem !important;
            line-height: 1.2 !important;
            white-space: nowrap;
        }

        .dt-search,
        .dataTables_filter {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dt-search input,
        .dataTables_filter input,
        .dt-length select,
        .dataTables_length select {
            min-height: 2.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            padding: 0.45rem 0.75rem;
            background: #ffffff;
        }

        .dt-info,
        .dataTables_info {
            color: #4b5563;
            font-size: 0.875rem;
        }

        .dt-paging,
        .dataTables_paginate {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 0.35rem;
        }

        @media (max-width: 768px) {
            .dt-layout-row,
            .dataTables_wrapper .row {
                flex-direction: column;
                align-items: stretch;
            }

            .dt-search,
            .dataTables_filter,
            .dt-buttons,
            .dataTables_wrapper .dt-buttons,
            .dt-paging,
            .dataTables_paginate {
                width: 100%;
                justify-content: flex-start;
                margin-left: 0;
            }

            .dt-search input,
            .dataTables_filter input {
                width: 100%;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-white to-sky-100 text-[var(--paragraph)] min-h-screen">
    
    {{-- Sidebar --}}
    @include('components.guru.sidebar')

    {{-- Konten Utama --}}
<main class="guru-main md:ml-64 min-h-screen">
    <div class="guru-content w-full max-w-none p-3 sm:p-4 md:p-6 lg:p-8">
        @yield('content')
    </div>
</main>

    <script>
new DataTable('#myTable',{

autoWidth:false,

responsive:true,

scrollX:true,

layout:{
topStart:{
buttons:[
{
extend:'excel',
exportOptions:{
columns:[0,1,2,3]
}
},
{
extend:'pdf',
exportOptions:{
columns:[0,1,2,3]
}
}
]
}
}

});
    </script>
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
