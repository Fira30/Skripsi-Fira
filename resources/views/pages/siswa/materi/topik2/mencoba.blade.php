@extends('layouts.siswa')

@section('title', 'Siswa | Topik 2 | Mencoba')

@section('content')
<style>
    .draggable-item {
        cursor: grab;
        transition: all 0.2s;
        user-select: none;
        touch-action: none;
    }
    .draggable-item:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }
    .draggable-item.dragging {
        opacity: 0.6;
        cursor: grabbing;
    }
    .dropzone {
        border: 3px dashed #cbd5e1;
        border-radius: 12px;
        min-height: 180px;
        padding: 1rem;
        transition: all 0.3s;
        background-color: #f8fafc;
        display: flex;
        flex-wrap: wrap;
        align-content: flex-start;
        gap: 0.75rem;
        touch-action: none;
    }
    .dropzone.drag-over {
        border-color: #3b82f6;
        background-color: #eff6ff;
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.2);
    }
    .dropzone.drag-over.correct {
        border-color: #22c55e;
        background-color: #f0fdf4;
        box-shadow: 0 0 20px rgba(34, 197, 94, 0.2);
    }
    .item-in-dropzone {
        cursor: grab;
        animation: slideIn 0.3s ease-out;
    }
    .drag-preview {
        position: fixed;
        z-index: 9999;
        pointer-events: none;
        width: min(220px, calc(100vw - 2rem));
        opacity: 0.92;
        transform: translate3d(0, 0, 0) scale(1.03);
    }
    .drag-source-hidden {
        opacity: 0.15;
    }
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-lg p-1 sm:p-4 mb-4 text-white flex items-center gap-4">
        <img src="{{ asset('img/logo ayo mencoba.png') }}" alt="Logo Ayo Mencoba" 
             class="w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-md bg-white p-1">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Ayo Mencoba</h1>
            <p class="text-sm sm:text-base text-green-100 mt-1">Topik: Pembagian Campuran</p>
        </div>
    </div>

    <!-- Informasi -->
    <div class="bg-white rounded-2xl shadow-lg p-3 sm:p-1 mb-4 border-l-4 border-purple-500">
        <div class="flex items-start gap-4">
            <div class="bg-purple-100 p-3 rounded-lg mr-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800 mb-3">💡 Selamat Datang di Bagian Mencoba!</h2>
                <p class="text-gray-700 text-base sm:text-lg mb-0">
                    Bagian mencoba yaitu siswa melakukan percobaan atau praktik langsung.
                </p>
            </div>
        </div>
    </div>

    <!-- Petunjuk Pengerjaan -->
    <div class="bg-white rounded-2xl shadow-lg p-1 sm:p-4 mb-4 border-l-4 border-indigo-500 w-full">
        <div class="flex items-start">
            <div class="bg-indigo-100 p-3 rounded-lg mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800 mb-3">📝 Petunjuk Pengerjaan</h2>
                <ol class="list-decimal list-inside space-y-3 text-gray-700 font-medium">
                        <li>Drag dan drop setiap item ke kotak yang sesuai</li>
                        <li>Pilih apakah termasuk <span class="font-semibold text-green-600">Campuran Homogen</span> atau <span class="font-semibold text-blue-600">Campuran Heterogen</span></li>
                        <li>Klik tombol "Cek Jawaban" setelah semua item ditempatkan</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Drag and Drop Section -->
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8 w-full">
        <h2 class="text-2xl font-bold text-gray-800 mb-8">🎯 Kelompokkan Campuran ke Kategorinya</h2>

        <!-- Dropzones Container -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Campuran Homogen -->
            <div>
                <div class="bg-gradient-to-br from-green-100 to-emerald-100 rounded-xl p-4 mb-4">
                    <h3 class="text-xl font-bold text-green-800 flex items-center">
                        <span class="bg-green-500 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3">✓</span>
                        Campuran Homogen
                    </h3>
                </div>
                <div id="homogen-dropzone" class="dropzone">
                    <!-- Items akan di-drop di sini -->
                </div>
            </div>

            <!-- Campuran Heterogen -->
            <div>
                <div class="bg-gradient-to-br from-blue-100 to-cyan-100 rounded-xl p-4 mb-4">
                    <h3 class="text-xl font-bold text-blue-800 flex items-center">
                        <span class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3">≠</span>
                        Campuran Heterogen
                    </h3>
                </div>
                <div id="heterogen-dropzone" class="dropzone">
                    <!-- Items akan di-drop di sini -->
                </div>
            </div>
        </div>

        <!-- Items to be dragged -->
        <div>
            <h3 class="text-lg font-bold text-gray-800 mb-4">📦 Drag Item Berikut:</h3>
            <div id="items-container" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <!-- Items akan di-generate oleh JavaScript -->
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex flex-col-reverse sm:flex-row justify-end mt-8 gap-3 sm:gap-4">
            <button id="reset-btn" 
                class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl shadow-md transition-all duration-300 font-semibold w-full sm:w-auto">
                🔄 Reset
            </button>
            <button id="check-btn" 
                class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-8 py-3 rounded-xl shadow-lg font-semibold transition-all duration-300 w-full sm:w-auto">
                ✅ Cek Jawaban
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const items = [
        { name: 'Air Gula', category: 'homogen', icon: '🍵' },
        { name: 'Air Garam', category: 'homogen', icon: '🧂' },
        { name: 'Air Teh', category: 'homogen', icon: '☕' },
        { name: 'Larutan Kopi', category: 'homogen', icon: '☕' },
        { name: 'Pasir + Air', category: 'heterogen', icon: '🏖️' },
        { name: 'Minyak + Air', category: 'heterogen', icon: '💧' },
        { name: 'Sampah Rumah Tangga', category: 'heterogen', icon: '🗑️' },
        { name: 'Tanah + Pasir', category: 'heterogen', icon: '⛱️' }
    ];

    let draggedElement = null;
    let touchDragState = null;

    function createItemElement(item, index, isClone = false) {
        const div = document.createElement('div');
        div.className = isClone
            ? 'draggable-item item-in-dropzone bg-white rounded-lg p-4 border-2 border-gray-300 shadow-md text-center mb-3 cursor-grab'
            : 'draggable-item bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg p-4 border-2 border-purple-300 shadow-md text-center';
        div.draggable = true;
        div.dataset.category = item.category;
        div.dataset.name = item.name;
        div.dataset.index = index;

        div.innerHTML = `
            <div class="text-3xl mb-2">${item.icon}</div>
            <p class="font-semibold text-gray-800 text-base">${item.name}</p>
        `;

        div.addEventListener('dragstart', handleDragStart);
        div.addEventListener('dragend', handleDragEnd);
        div.addEventListener('touchstart', handleTouchStart, { passive: false });
        div.addEventListener('touchmove', handleTouchMove, { passive: false });
        div.addEventListener('touchend', handleTouchEnd);
        div.addEventListener('pointerdown', handlePointerDown);

        return div;
    }

    function initializeItems() {
        const container = document.getElementById('items-container');
        container.innerHTML = '';
        
        items.forEach((item, index) => {
            container.appendChild(createItemElement(item, index));
        });
    }

    function handleDragStart(e) {
        draggedElement = this;
        this.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
    }

    function handleDragEnd(e) {
        this.classList.remove('dragging');
    }

    function getDropzoneFromPoint(x, y) {
        const element = document.elementFromPoint(x, y);
        return element ? element.closest('.dropzone') : null;
    }

    function moveItemToDropzone(itemElement, dropzone) {
        if (!itemElement || !dropzone) {
            return false;
        }

        const clone = createItemElement({
            name: itemElement.dataset.name,
            category: itemElement.dataset.category,
            icon: itemElement.querySelector('.text-3xl')?.textContent || '📦'
        }, itemElement.dataset.index, true);

        dropzone.appendChild(clone);
        itemElement.classList.add('drag-source-hidden');
        return true;
    }

    function clearTouchPreview() {
        document.querySelectorAll('.drag-preview').forEach(preview => preview.remove());
        document.querySelectorAll('.drag-source-hidden').forEach(item => item.classList.remove('drag-source-hidden'));
    }

    function handleTouchStart(e) {
        if (!e.touches || e.touches.length !== 1) {
            return;
        }

        const touch = e.touches[0];
        draggedElement = this;
        touchDragState = {
            source: this,
            startX: touch.clientX,
            startY: touch.clientY,
            preview: null,
            isDragging: false
        };
    }

    function handleTouchMove(e) {
        if (!touchDragState || touchDragState.source !== this || !e.touches || e.touches.length !== 1) {
            return;
        }

        const touch = e.touches[0];
        const deltaX = Math.abs(touch.clientX - touchDragState.startX);
        const deltaY = Math.abs(touch.clientY - touchDragState.startY);

        if (!touchDragState.isDragging && (deltaX > 8 || deltaY > 8)) {
            touchDragState.isDragging = true;
            touchDragState.preview = this.cloneNode(true);
            touchDragState.preview.classList.add('drag-preview');
            document.body.appendChild(touchDragState.preview);
            this.classList.add('dragging');
        }

        if (touchDragState.isDragging && touchDragState.preview) {
            touchDragState.preview.style.left = `${touch.clientX - touchDragState.preview.offsetWidth / 2}px`;
            touchDragState.preview.style.top = `${touch.clientY - 24}px`;
        }

        if (touchDragState.isDragging) {
            e.preventDefault();
            const dropzone = getDropzoneFromPoint(touch.clientX, touch.clientY);

            document.querySelectorAll('.dropzone').forEach(zone => zone.classList.remove('drag-over'));
            if (dropzone) {
                dropzone.classList.add('drag-over');
            }
        }
    }

    function handleTouchEnd(e) {
        if (!touchDragState || touchDragState.source !== this) {
            return;
        }

        const state = touchDragState;
        const touch = e.changedTouches && e.changedTouches[0];
        const dropzone = touch ? getDropzoneFromPoint(touch.clientX, touch.clientY) : null;

        this.classList.remove('dragging');
        document.querySelectorAll('.dropzone').forEach(zone => zone.classList.remove('drag-over'));

        if (state.isDragging && dropzone) {
            moveItemToDropzone(this, dropzone);
        }

        clearTouchPreview();
        draggedElement = null;
        touchDragState = null;
    }

    function handlePointerDown(e) {
        if (e.pointerType !== 'touch') {
            return;
        }

        // Pointer events on mobile still rely on the touch handlers above,
        // but this keeps Safari/Chromium from treating the element as text selection.
        e.preventDefault();
    }

    function setupDropzones() {
        const dropzones = document.querySelectorAll('.dropzone');
        
        dropzones.forEach(zone => {
            zone.addEventListener('dragover', handleDragOver);
            zone.addEventListener('dragleave', handleDragLeave);
            zone.addEventListener('drop', handleDrop);
        });
    }

    function handleDragOver(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        this.classList.add('drag-over');
    }

    function handleDragLeave(e) {
        if (e.target === this) {
            this.classList.remove('drag-over');
        }
    }

    function handleDrop(e) {
        e.preventDefault();
        this.classList.remove('drag-over');
        
        if (draggedElement) {
            moveItemToDropzone(draggedElement, this);
        }
    }

    function resetAll() {
        document.querySelectorAll('.item-in-dropzone').forEach(item => item.remove());
        document.querySelectorAll('.dropzone').forEach(zone => {
            zone.classList.remove('correct', 'drag-over');
        });
        document.querySelectorAll('.drag-source-hidden').forEach(item => item.classList.remove('drag-source-hidden'));
        clearTouchPreview();
    }

    function checkAnswers() {
        const homogenZone = document.getElementById('homogen-dropzone');
        const heterogenZone = document.getElementById('heterogen-dropzone');
        
        let allCorrect = true;
        
        // Check homogen zone
        homogenZone.querySelectorAll('.item-in-dropzone').forEach(item => {
            if (item.dataset.category !== 'homogen') {
                allCorrect = false;
            }
        });
        
        // Check heterogen zone
        heterogenZone.querySelectorAll('.item-in-dropzone').forEach(item => {
            if (item.dataset.category !== 'heterogen') {
                allCorrect = false;
            }
        });
        
        // Check jika semua item sudah di-place
        const totalItems = document.querySelectorAll('.item-in-dropzone').length;
        if (totalItems !== items.length) {
            allCorrect = false;
        }
        
        if (allCorrect && totalItems === items.length) {
            document.getElementById('homogen-dropzone').classList.add('correct');
            document.getElementById('heterogen-dropzone').classList.add('correct');
            
            Swal.fire({
                title: 'Selamat! 🎉',
                text: 'Semua pengelompokan kamu benar! Silakan lanjut ke halaman berikutnya.',
                icon: 'success',
                confirmButtonText: 'Lanjutkan',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then(result => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('materi2.menalar') }}";
                }
            });
        } else {
            Swal.fire({
                title: 'Oops...',
                text: 'Ada yang belum tepat! Pastikan semua item terdistribusi dengan benar ke kategorinya.',
                icon: 'error',
                confirmButtonText: 'Coba Lagi'
            });
        }
    }

    document.getElementById('reset-btn').addEventListener('click', resetAll);
    document.getElementById('check-btn').addEventListener('click', checkAnswers);

    // Initialize
    initializeItems();
    setupDropzones();
</script>
@endsection


