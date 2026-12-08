@extends('layouts.guru')

@section('title', 'Guru | Mengkomunikasikan')

@section('content')
<div>
    <div class="w-full max-w-screen-2xl mx-auto">
        <h1 class="text-xl sm:text-2xl font-bold text-white mb-4 p-3 bg-sky-900 rounded-lg">Mengkomunikasikan</h1>

        <!-- Action Buttons -->
        <div class="mb-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="flex flex-col sm:flex-row gap-2">
                <button id="btnPrint" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full sm:w-auto">
                    <i class="fas fa-print mr-1"></i> Cetak
                </button>
                <button id="btnExcel" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded w-full sm:w-auto">
                    <i class="fas fa-file-excel mr-1"></i> Export Excel
                </button>
            </div>
            <div class="relative w-full lg:w-auto">
                <input type="text" id="tableSearch" class="border rounded py-2 px-3 w-full lg:w-64" placeholder="Cari...">
            </div>
        </div>

        <!-- Tabel untuk Menampilkan Data -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden border border-stone-700 p-3 sm:p-5">
            <div class="md:hidden space-y-3">
                @forelse ($komunikasis as $komunikasi)
                    <div class="rounded-xl border border-gray-200 p-4 bg-gray-50">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-semibold text-gray-500">{{ $komunikasi->datetime ?? '-' }}</p>
                            <span class="text-xs font-bold text-blue-700 bg-blue-100 px-2 py-1 rounded-full">NISN {{ $komunikasi->nisn }}</span>
                        </div>
                        <p class="font-semibold text-gray-800">{{ $komunikasi->siswa->nama_lengkap ?? '-' }}</p>
                        <p class="text-xs text-gray-500 mt-1">
                            @if($komunikasi->id_kategori == 1)
                                Bab 1: Mengkomunikasikan
                            @elseif($komunikasi->id_kategori == 2)
                                Bab 2: Mengkomunikasikan
                            @elseif($komunikasi->id_kategori == 3)
                                Bab 3: Mengkomunikasikan
                            @else
                                -
                            @endif
                        </p>

                        <div class="mt-3 space-y-2 text-sm">
                            <p><span class="font-semibold text-gray-700">Pertanyaan:</span> {{ Str::limit($komunikasi->pertanyaan, 85) }}</p>
                            <p><span class="font-semibold text-gray-700">Jawaban:</span> {{ Str::limit($komunikasi->jawaban ?? '-', 85) }}</p>
                            <p><span class="font-semibold text-gray-700">Nilai:</span> {{ $komunikasi->nilai ?? '-' }}</p>
                        </div>

                        <div class="mt-3 flex items-center gap-3">
                            <a href="{{ route('komunikasi.edit', ['id' => $komunikasi->id_feedback]) }}" class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-yellow-100 text-yellow-700 font-semibold text-sm">Edit</a>
                            <form action="{{ route('komunikasi.destroy', ['id' => $komunikasi->id_feedback]) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin ingin menghapus?')" class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-red-100 text-red-700 font-semibold text-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-gray-300 p-6 text-center text-gray-500">Belum ada data komunikasi siswa.</div>
                @endforelse
            </div>

            <div class="hidden md:block overflow-x-auto">
                <table class="w-full table-auto" id="komunikasiTable">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-2 py-2">No</th>
                            <th class="px-2 py-2">NISN</th>
                            <th class="px-2 py-2">Nama Lengkap</th>
                            <th class="px-2 py-2">Kategori</th>
                            <th class="px-2 py-2 max-w-[180px]">Pertanyaan</th>
                            <th class="px-2 py-2 max-w-[180px]">Jawaban</th>
                            <th class="px-2 py-2 w-[60px]">Nilai</th>
                            
                            <th class="px-2 py-2 w-[120px]">Tanggal</th>
                            <th class="px-2 py-2 w-[120px] min-w-[120px]">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                <tbody>
                    @forelse ($komunikasis as $i => $komunikasi)
                        <tr class="border-b text-center">
                            <td class="px-4 py-2">{{ ($komunikasis->currentPage() - 1) * $komunikasis->perPage() + $loop->iteration }}</td>
                            <td class="px-4 py-2">{{ $komunikasi->nisn }}</td>
                            <td class="px-4 py-2">{{ $komunikasi->siswa->nama_lengkap ?? '-' }}</td>
                            <td class="px-4 py-2">
                                @if($komunikasi->id_kategori == 1)
                                    Bab 1: Mengkomunikasikan
                                @elseif($komunikasi->id_kategori == 2)
                                    Bab 2: Mengkomunikasikan
                                @elseif($komunikasi->id_kategori == 3)
                                    Bab 3: Mengkomunikasikan
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-2 max-w-[220px] whitespace-normal break-words text-left">{{ Str::limit($komunikasi->pertanyaan, 200) }}</td>
                            <td class="px-4 py-2 max-w-[220px] whitespace-normal break-words text-left">{{ Str::limit($komunikasi->jawaban ?? '-', 200) }}</td>
                            <td class="px-4 py-2">{{ $komunikasi->nilai ?? '-' }}</td>
                            
                            <td class="px-2 py-2 text-xs"> {{ $komunikasi->datetime ?? '-' }} </td>
                            <td class="px-2 py-2 w-[120px] min-w-[120px] whitespace-nowrap">
    <div class="flex justify-center items-center gap-2">

        <a href="{{ route('komunikasi.edit', ['id' => $komunikasi->id_feedback]) }}"
           class="text-yellow-500 hover:text-yellow-600 flex-shrink-0">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5"
                 viewBox="0 0 24 24"
                 fill="currentColor">
                <path d="m18.988 2.012 3 3L19.701 7.3l-3-3zM8 16h3l7.287-7.287-3-3L8 13z"></path>
                <path d="M19 19H8.158c-.026 0-.053.01-.079.01-.033 0-.066-.009-.1-.01H5V5h6.847l2-2H5c-1.103 0-2 .896-2 2v14c0 1.104.897 2 2 2h14a2 2 0 0 0 2-2v-8.668l-2 2V19z"></path>
            </svg>

        </a>

        <form action="{{ route('komunikasi.destroy', ['id' => $komunikasi->id_feedback]) }}"
              method="POST">

            @csrf
            @method('DELETE')

            <button onclick="return confirm('Yakin ingin menghapus?')"
                    class="text-red-500 hover:text-red-600 flex-shrink-0">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     viewBox="0 0 24 24"
                     fill="currentColor">
                    <path d="M6 7H5v13a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7H6zm4 12H8v-9h2v9zm6 0h-2v-9h2v9zm.618-15L15 2H9L7.382 4H3v2h18V4z"></path>
                </svg>

            </button>

        </form>

    </div>
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-2 text-center text-gray-500">Belum ada data komunikasi siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $komunikasis->links() }}
        </div>
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        let table = $('#komunikasiTable').DataTable({
            paging: false,
            info: false,
            searching: true
        });
        
        // Search functionality
        $('#tableSearch').on('keyup', function() {
            table.search(this.value).draw();
        });
        
        // Print function
        $('#btnPrint').on('click', function() {
            window.print();
        });
        
        // Excel export
        $('#btnExcel').on('click', function() {
            window.location.href = "{{ route('komunikasi.guru.export') }}";
        });
    });
</script>

<style>
#komunikasiTable svg{
    width:20px !important;
    height:20px !important;
    min-width:20px !important;
    min-height:20px !important;
}

#komunikasiTable td,
#komunikasiTable th{
    vertical-align:middle;
}

#komunikasiTable .max-w-\[180px\]{
    word-break:break-word;
}
</style>
@endpush

@endsection
