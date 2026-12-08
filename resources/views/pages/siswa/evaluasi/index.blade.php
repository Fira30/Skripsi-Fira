@extends('layouts.kuis')

@section('title', 'Siswa | Evaluasi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 min-h-screen w-full bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50">

    <!-- ================== AREA SOAL ================== -->
    <div class="lg:col-span-8 p-4 sm:p-6 lg:p-8 order-2 lg:order-1 pb-28 lg:pb-8">
        <form id="quizForm" method="POST" action="{{ route('evaluasi.submit') }}">
            @csrf

            @foreach ($questions as $index => $question)
            <div id="q{{ $index }}" class="quiz-question {{ $index === 0 ? '' : 'hidden' }}">

                <!-- Header -->
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl p-4 sm:p-6 mb-5 sm:mb-6 shadow-lg">
                    <h1 class="text-2xl sm:text-3xl font-bold mb-2">📝 Evaluasi</h1>
                    <p class="text-sm sm:text-base lg:text-lg font-semibold bg-white/20 inline-block px-3 sm:px-4 py-1 rounded-lg">
                        Pertanyaan {{ $index + 1 }} dari {{ count($questions) }}
                    </p>
                </div>

                <!-- Card Pertanyaan -->
                <div class="bg-white rounded-2xl shadow-xl p-4 sm:p-6 lg:p-8 mb-6 sm:mb-8 border-2 border-indigo-200">
                    <h4 class="font-bold text-base sm:text-lg lg:text-xl mb-5 sm:mb-6 text-gray-800 leading-relaxed">
                        {{ $question->pertanyaan }}
                    </h4>

                    @php
                        $options = ['a','b','c','d'];
                    @endphp

                    @foreach ($options as $opt)
                    <div class="mb-4">
                        <input
                            id="q{{ $index }}-{{ $opt }}"
                            type="radio"
                            name="q{{ $index }}"
                            value="{{ strtoupper($opt) }}"
                            class="hidden peer">

                        <label for="q{{ $index }}-{{ $opt }}"
                            class="block w-full p-3 sm:p-4 border-2 rounded-xl cursor-pointer text-sm sm:text-base
                            bg-gradient-to-r from-gray-50 to-white
                            peer-checked:from-green-100 peer-checked:to-emerald-100
                            peer-checked:border-green-500 peer-checked:text-green-700
                            hover:from-blue-50 hover:to-indigo-50
                            transition-all duration-200">
                            <span class="font-bold mr-2">{{ strtoupper($opt) }}.</span>
                            {{ $question->{'opsi_' . $opt} }}
                        </label>
                    </div>
                    @endforeach
                </div>

                <!-- Navigasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    @if ($index > 0)
                    <button type="button" onclick="showQuestion({{ $index - 1 }})"
                        class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white py-3 rounded-xl font-bold shadow hover:opacity-90 w-full">
                        ⬅ Sebelumnya
                    </button>
                    @endif

                    @if ($index < count($questions) - 1)
                    <button type="button" onclick="showQuestion({{ $index + 1 }})"
                        class="bg-gradient-to-r from-yellow-500 to-orange-500 text-white py-3 rounded-xl font-bold shadow hover:opacity-90 w-full">
                        Selanjutnya ➡
                    </button>
                    @else
                    @endif
                </div>

            </div>
            @endforeach
        </form>
    </div>

    <!-- ================== SIDEBAR ================== -->
    <div class="lg:col-span-4 p-4 sm:p-6 bg-white/70 backdrop-blur-md lg:border-l order-1 lg:order-2 lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto">

        <!-- Timer -->
        <div class="bg-gradient-to-r from-red-500 to-pink-500 text-white rounded-xl p-4 mb-4 sm:mb-6 shadow">
            ⏱ Waktu Tersisa:
            <span id="timer" class="text-xl sm:text-2xl font-bold ml-2">30:00</span>
        </div>

        <!-- Total Soal -->
        <div class="bg-white rounded-xl shadow p-4 mb-4 sm:mb-6 border-l-4 border-blue-500">
            📘 Total Soal:
            <span class="font-bold text-blue-600">{{ count($questions) }}</span>
        </div>

        <!-- Navigasi Soal -->
        <div class="bg-white rounded-xl shadow p-4 mb-4 sm:mb-6">
            <h3 class="font-bold mb-3 text-purple-700">🔢 Navigasi Soal</h3>
            <div class="grid grid-cols-4 sm:grid-cols-5 gap-2" id="question-navz">
                @for ($i = 0; $i < count($questions); $i++)
                <button type="button" onclick="showQuestion({{ $i }})"
                    class="h-10 sm:h-12 rounded-lg font-bold border-2 border-gray-300 bg-white hover:border-indigo-400 transition text-sm sm:text-base">
                    {{ $i + 1 }}
                </button>
                @endfor
            </div>
        </div>

        <!-- Tombol Selesai -->
        <button onclick="confirmFinish()"
            class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-3 rounded-xl font-bold shadow hover:opacity-90 mb-6">
            🏁 Selesai Evaluasi
        </button>

        <!-- Keterangan -->
        <div class="bg-white rounded-xl shadow p-4 sm:p-6">
            <p class="font-bold mb-4 text-lg sm:text-xl text-indigo-700">ℹ Keterangan</p>

            <div class="space-y-3 text-base sm:text-lg">
                <div class="flex items-center">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg border bg-white mr-3 sm:mr-4"></div>
                    <span class="font-semibold text-gray-500">Belum dijawab</span>
                </div>

                <div class="flex items-center">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-green-500 mr-3 sm:mr-4"></div>
                    <span class="font-semibold text-green-600">Sudah dijawab</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================== MOBILE BOTTOM NAV ================== -->
<div class="fixed bottom-0 left-0 right-0 lg:hidden z-40 px-3 pb-3 pt-2 bg-white/90 backdrop-blur border-t border-indigo-100">
    <div class="max-w-xl mx-auto">
        <div id="mobileProgressText" class="text-center text-xs font-semibold text-indigo-700 mb-2">Soal 1 / {{ count($questions) }}</div>
        <div class="grid grid-cols-3 gap-2">
            <button id="mobilePrevBtn" type="button"
                class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white py-2.5 rounded-lg text-sm font-bold shadow disabled:opacity-40 disabled:cursor-not-allowed">
                ⬅ Prev
            </button>
            <button id="mobileNextBtn" type="button"
                class="bg-gradient-to-r from-yellow-500 to-orange-500 text-white py-2.5 rounded-lg text-sm font-bold shadow">
                Next ➡
            </button>
            <button id="mobileFinishBtn" type="button"
                class="hidden bg-gradient-to-r from-green-600 to-emerald-600 text-white py-2.5 rounded-lg text-sm font-bold shadow">
                ✅ Selesai
            </button>
        </div>
    </div>
</div>

{{-- ================== SCRIPT ================== --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
    let timeLeft = 1800;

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
        let currentQuestion = 0;
        const totalQuestions = {{ count($questions) }};
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function updateActiveQuestionNav(index) {
            $('#question-navz button')
                .removeClass('ring-2 ring-indigo-500 ring-offset-2')
                .eq(index)
                .addClass('ring-2 ring-indigo-500 ring-offset-2');
        }

        function updateMobileControls(index) {
            $('#mobileProgressText').text(`Soal ${index + 1} / ${totalQuestions}`);

            if (index === 0) {
                $('#mobilePrevBtn').prop('disabled', true);
            } else {
                $('#mobilePrevBtn').prop('disabled', false);
            }

            if (index === totalQuestions - 1) {
                $('#mobileNextBtn').addClass('hidden');
                $('#mobileFinishBtn').removeClass('hidden');
            } else {
                $('#mobileNextBtn').removeClass('hidden');
                $('#mobileFinishBtn').addClass('hidden');
            }
        }

        window.showQuestion = function (index) {
            if (index < 0 || index >= totalQuestions) return;

            const applyUIUpdate = () => {
                currentQuestion = index;
                updateActiveQuestionNav(index);
                updateMobileControls(index);

                if (window.innerWidth < 1024) {
                    window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
                }
            };

            if (index === currentQuestion && $('#q' + index).is(':visible')) {
                applyUIUpdate();
                return;
            }

            if (prefersReducedMotion) {
                $('.quiz-question').hide();
                $('#q' + index).show();
                applyUIUpdate();
                return;
            }

            const $current = $('#q' + currentQuestion);
            const $target = $('#q' + index);

            $current.stop(true, true).fadeOut(120, function () {
                $target.stop(true, true).fadeIn(170);
                applyUIUpdate();
            });
        };

        $('input[type=radio]').on('change', function () {
            let qIndex = $(this).attr('name').replace('q', '');
            $('#question-navz button').eq(qIndex)
                .removeClass('bg-white border-gray-300')
                .addClass('bg-green-500 border-green-500 text-white');
        });

        $('#mobilePrevBtn').on('click', function () {
            if (currentQuestion > 0) {
                showQuestion(currentQuestion - 1);
            }
        });

        $('#mobileNextBtn').on('click', function () {
            if (currentQuestion < totalQuestions - 1) {
                showQuestion(currentQuestion + 1);
            }
        });

        $('#mobileFinishBtn').on('click', function () {
            confirmFinish();
        });

        updateActiveQuestionNav(currentQuestion);
        updateMobileControls(currentQuestion);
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
                text: 'Semua pertanyaan wajib dijawab.',
                icon: 'warning'
            });
        } else {
            Swal.fire({
                title: 'Konfirmasi',
                text: 'Yakin ingin menyelesaikan evaluasi?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Selesai'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('quizForm').submit();
                }
            });
        }
    }
</script>
@endsection
