@extends('layouts.kuis')

@section('title', 'Siswa | Topik 1 | KUIS')

@section('content')
<div class="min-h-screen w-full bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 lg:grid lg:grid-cols-12">

    <!-- ================== AREA SOAL ================== -->
    <div class="w-full lg:col-span-8 p-4 sm:p-6 lg:p-8 order-2 lg:order-1">
        <form id="quizForm" method="POST" action="{{ route('kuis.submit') }}">
            @csrf
            <input type="hidden" name="id_kategori" value="1">

            @foreach ($questions as $index => $question)
            <div id="q{{ $index }}" class="quiz-question {{ $index === 0 ? '' : 'hidden' }}">

                <!-- Header Soal -->
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl p-4 sm:p-4 mb-5 shadow-lg">
                    <h1 class="text-2xl sm:text-3xl font-bold mb-2">🎯 Kuis IPA</h1>

                    <p class="text-base font-semibold bg-white/20 inline-block px-3 sm:px-4 py-1 rounded-lg">
                        Pertanyaan {{ $index + 1 }} dari {{ count($questions) }}
                    </p>
                </div>

                <!-- Card Pertanyaan -->
                <div class="bg-white rounded-2xl shadow-xl p-4 sm:p-6 lg:p-8 mb-8 border-2 border-indigo-200">

                    <h4 class="font-bold text-base sm:text-xl mb-6 text-gray-800 leading-relaxed">
                        {{ $question->pertanyaan }}
                    </h4>

                    @foreach (['a','b','c','d'] as $opt)
                    <div class="mb-4">

                        <input
                            id="q{{ $index }}-{{ $opt }}"
                            type="radio"
                            name="q{{ $index }}"
                            value="{{ strtoupper($opt) }}"
                            class="hidden peer">

                        <label
                            for="q{{ $index }}-{{ $opt }}"
                            class="block w-full p-3 sm:p-4 border-2 rounded-xl cursor-pointer text-base
                            bg-gradient-to-r from-gray-50 to-white
                            peer-checked:from-green-100 peer-checked:to-emerald-100
                            peer-checked:border-green-500 peer-checked:text-green-700
                            hover:from-blue-50 hover:to-indigo-50
                            transition-all duration-200">

                            <span class="font-bold mr-2">
                                {{ strtoupper($opt) }}.
                            </span>

                            {{ $question->{'opsi_' . $opt} }}

                        </label>

                    </div>
                    @endforeach

                </div>

                <!-- Navigasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">

                    @if ($index > 0)
                    <button
                        type="button"
                        onclick="showQuestion({{ $index - 1 }})"
                        class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white py-3 rounded-xl font-bold shadow hover:opacity-90 w-full">

                        ⬅ Sebelumnya

                    </button>
                    @endif

                    @if ($index < count($questions) - 1)
                    <button
                        type="button"
                        onclick="showQuestion({{ $index + 1 }})"
                        class="bg-gradient-to-r from-yellow-500 to-orange-500 text-white py-3 rounded-xl font-bold shadow hover:opacity-90 w-full">

                        Selanjutnya ➡

                    </button>
                    @endif

                </div>

            </div>
            @endforeach

        </form>
    </div>

    <!-- ================== SIDEBAR ================== -->
    <div class="w-full lg:col-span-4 p-4 sm:p-6 bg-white/70 backdrop-blur-md border-b lg:border-b-0 lg:border-l order-1 lg:order-2">

        <!-- Timer -->
        <div class="bg-gradient-to-r from-red-500 to-pink-500 text-white rounded-xl p-4 mb-4 sm:mb-6 shadow">

            ⏱ Waktu Tersisa:

            <span id="timer" class="text-xl sm:text-2xl font-bold ml-2">
                10:00
            </span>

        </div>

        <!-- Total Soal -->
        <div class="bg-white rounded-xl shadow p-4 mb-4 sm:mb-6 border-l-4 border-blue-500 text-base">

            📘 Total Soal:

            <span class="font-bold text-blue-600">
                {{ count($questions) }}
            </span>

        </div>

        <!-- Navigasi Nomor -->
        <div class="bg-white rounded-xl shadow p-4 mb-4 sm:mb-6">

            <h3 class="font-bold mb-3 text-purple-700">
                🔢 Navigasi Soal
            </h3>

            <div class="grid grid-cols-4 sm:grid-cols-5 gap-2" id="question-navz">

                @for ($i = 0; $i < count($questions); $i++)
                <button
                    onclick="showQuestion({{ $i }})"
                    class="h-10 sm:h-12 rounded-lg font-bold text-base border-2 border-gray-300 bg-white hover:border-indigo-400 transition">

                    {{ $i + 1 }}

                </button>
                @endfor

            </div>

        </div>

        <!-- Tombol Selesai -->
        <button
            onclick="confirmFinish()"
            class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-3 rounded-xl font-bold shadow hover:opacity-90 mb-6">

            🏁 Selesai Kuis

        </button>

        <!-- Keterangan -->
        <div class="bg-white rounded-xl shadow p-4 sm:p-6">

            <p class="font-bold mb-4 text-lg sm:text-xl text-indigo-700 flex items-center">
                ℹ Keterangan
            </p>

            <div class="space-y-3 text-base">

                <div class="flex items-center">

                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg border-2 border-gray-100 bg-white mr-3 sm:mr-4"></div>

                    <span class="font-semibold text-gray-500">
                        Belum dijawab
                    </span>

                </div>

                <div class="flex items-center">

                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg border-2 border-green-300 bg-green-500 mr-3 sm:mr-4"></div>

                    <span class="font-semibold text-green-500">
                        Sudah dijawab
                    </span>

                </div>

            </div>

        </div>

    </div>
</div>

{{-- ================== SCRIPT ================== --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>

    let timeLeft = 600;

    function startTimer() {

        const timerInterval = setInterval(() => {

            if (timeLeft <= 0) {

                clearInterval(timerInterval);

                confirmFinish();

            } else {

                timeLeft--;

                document.getElementById('timer').textContent = formatTime(timeLeft);

            }

        }, 1000);

    }

    function formatTime(seconds) {

        const minutes = Math.floor(seconds / 60);

        const remainingSeconds = seconds % 60;

        return `${minutes}:${remainingSeconds < 10 ? '0' : ''}${remainingSeconds}`;

    }

    window.onload = startTimer;

    $(document).ready(function () {

        window.showQuestion = function (index) {

            $('.quiz-question').hide();

            $('#q' + index).show();

        };

        $('input[type=radio]').on('change', function () {

            let qIndex = $(this).attr('name').replace('q', '');

            $('#question-navz button').eq(qIndex)
                .removeClass('bg-white border-gray-300 text-gray-700')
                .addClass('bg-green-500 border-green-500 text-white');

        });

    });

    function confirmFinish() {

        let allAnswered = true;

        $('input[type=radio]').each(function () {

            let name = $(this).attr('name');

            if ($('input[name="' + name + '"]:checked').length === 0) {

                allAnswered = false;

                return false;

            }

        });

        if (!allAnswered) {

            Swal.fire({

                title: 'Peringatan',

                text: 'Anda harus menjawab semua pertanyaan.',

                icon: 'warning',

                confirmButtonText: 'OK'

            });

        } else {

            Swal.fire({

                title: 'Konfirmasi',

                text: 'Apakah Anda yakin ingin menyelesaikan kuis?',

                icon: 'question',

                showCancelButton: true,

                confirmButtonText: 'Ya, Selesai!'

            }).then((result) => {

                if (result.isConfirmed) {

                    document.getElementById('quizForm').submit();

                }

            });

        }

    }

</script>
@endsection