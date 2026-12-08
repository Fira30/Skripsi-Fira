@extends('layouts.guru')

@section('title', 'Guru | Feedback Siswa')

@section('content')
<div class="max-w-7xl mx-auto mt-6">
    <h1 class="text-2xl font-bold text-white mb-4 p-3 bg-emerald-800 rounded-lg">Feedback Siswa</h1>

    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
            {{ session('success') }}
        </div>
    @endif

    @forelse ($feedbacks as $item)
        <form action="{{ route('feedback.guru.store') }}" method="POST" class="mb-4">
            @csrf
            <div class="bg-white rounded-lg shadow-md p-4 space-y-2">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-md font-semibold text-gray-700">{{ $item->siswa->nama_lengkap }} - Sekolah SMPN 27 Banjarmasin - {{ $item->siswa->kelas }}</h2>
                        <p class="text-sm text-gray-500">
                            Kategori: 
                            @switch($item->id_kategori)
                                @case(1) Peran Energi @break
                                @case(2) Energi Fosil @break
                                @case(3) Energi Alternatif @break
                                @default -
                            @endswitch
                        </p>
                    </div>
                    <p class="text-xs text-gray-400">{{ $item->datetime }}</p>
                </div>

                <div class="bg-sky-100 p-3 rounded">
                    <p class="font-semibold text-gray-800">Pertanyaan:</p>
                    <p class="text-sm text-gray-700">{{ $item->pertanyaan }}</p>
                </div>

                <div class="bg-yellow-100 p-3 rounded">
                    <p class="font-semibold text-gray-800">Jawaban Siswa:</p>
                    <p class="text-sm italic text-gray-700">{{ $item->jawaban }}</p>
                </div>

                <div>
                    <label class="font-semibold text-gray-800 block mb-1">Feedback Guru:</label>
                    <textarea name="feedback[{{ $item->id_feedback }}]" rows="3" class="w-full border rounded px-3 py-2" required></textarea>
                </div>

                <div class="text-right">
                    <button type="submit" class="bg-sky-600 text-white px-4 py-2 rounded hover:bg-sky-700">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    @empty
        <div class="bg-yellow-100 text-yellow-800 p-4 rounded shadow">
            Semua feedback telah diisi 🎉
        </div>
    @endforelse
</div>
@endsection
