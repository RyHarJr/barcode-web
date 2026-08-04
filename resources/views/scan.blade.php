<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner Terminal - Barcoventory</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
</head>

<body class="min-h-screen bg-[#F8FAFC] flex flex-col font-sans selection:bg-blue-500 selection:text-white">

    <!-- Top Navigation -->
    <nav class="w-full px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div
                class="w-10 h-10 rounded-xl bg-[#0B2447] text-white flex items-center justify-center font-bold text-lg tracking-wider font-mono-code shadow-md shadow-blue-900/20">
                BV
            </div>
            <div>
                <div class="font-bold text-slate-800 leading-none tracking-tight">BARCOVENTORY</div>
                <div class="text-[10px] text-blue-600 font-mono-code tracking-widest mt-0.5 font-bold uppercase">Scanner
                    Terminal</div>
            </div>
        </div>

        <div>
            @auth
                <a href="{{ route('dashboard') }}"
                    class="text-sm font-semibold text-slate-600 hover:text-blue-700 bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm transition-colors flex items-center gap-2">
                    Masuk Dashboard &rarr;
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="text-sm font-semibold text-slate-600 hover:text-blue-700 bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Login Operator
                </a>
            @endauth
        </div>
    </nav>

    <!-- Main Scanner Area -->
    <main class="flex-1 flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8 py-12 w-full max-w-4xl mx-auto"
        x-data="{
            showModal: {{ request()->has('barcode') ? 'true' : 'false' }},
            closeResultModal() {
                this.showModal = false;
                if (window.history.replaceState) {
                    window.history.replaceState(null, '', '{{ route('scan.index') }}');
                }
                if (typeof window.startCamera === 'function') {
                    setTimeout(() => window.startCamera(), 300);
                }
            }
        }">

        <div
            class="w-full bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden transform transition-all duration-300">
            <!-- Scan Input Form -->
            <div class="bg-gradient-to-br from-[#0B2447] to-[#1E3A8A] p-8 sm:p-12 text-center relative overflow-hidden">
                <!-- Background Pattern -->
                <div class="absolute inset-0 opacity-10 pointer-events-none"
                    style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;">
                </div>

                <h1 class="text-3xl sm:text-4xl font-bold text-white mb-2 relative z-10">Scan Barcode Barang</h1>
                <p class="text-blue-200 text-sm sm:text-base mb-8 relative z-10">Arahkan scanner ke barcode atau ketik
                    ID secara manual.</p>

                <form action="{{ route('scan.search') }}" method="GET" class="relative max-w-lg mx-auto z-10"
                    id="scanForm" x-data="{ focused: false }">
                    <div class="relative group" :class="{ 'ring-4 ring-blue-400/30 rounded-2xl': focused }">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-6 h-6 text-slate-400 group-focus-within:text-blue-500 transition-colors"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                        </div>
                        <input type="text" name="barcode" id="barcodeInput" value="{{ request('barcode') }}"
                            placeholder="Contoh: BAR-XXXXXXXX" autocomplete="off" @focus="focused = true"
                            @blur="focused = false"
                            class="block w-full pl-12 pr-32 py-4 sm:py-5 bg-white border-none rounded-2xl text-lg font-mono-code text-slate-900 shadow-inner focus:ring-0 placeholder:text-slate-300 transition-all">
                        <div class="absolute inset-y-0 right-2 flex items-center">
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl font-semibold shadow-sm transition-colors text-sm">
                                Cari
                            </button>
                        </div>

                    </div>

                    <!-- Camera Toggle Button -->
                    <div class="mt-6 flex justify-center" id="cameraBtnContainer">
                        <button type="button" id="cameraBtn"
                            class="flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 text-blue-100 rounded-lg transition-colors text-sm font-medium border border-white/20 backdrop-blur-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Buka Kamera Scan</span>
                        </button>
                    </div>

                    <!-- Camera Reader Wrapper -->
                    <div id="reader-wrapper"
                        class="mt-6 rounded-2xl overflow-hidden shadow-inner bg-white/10 border-4 border-white/5 max-w-sm mx-auto relative z-20 hidden">
                        <div id="reader" width="100%"></div>
                    </div>
                </form>
            </div>

            <!-- Idle State (when no modal) -->
            <div x-show="!showModal" class="py-12 px-2 bg-white text-center rounded-b-3xl">
                <div id="idleState" class="animate-[fadeIn_0.5s_ease-out_both] text-slate-400">
                    <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>
                    <p class="text-sm font-medium tracking-wide">MENUNGGU INPUT SCANNER...</p>
                </div>
            </div>
        </div>

        <!-- Modal Result -->
        <div x-show="showModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
            style="display: none;">
            <!-- Backdrop -->
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="closeResultModal()"></div>

            <!-- Modal Content -->
            <div x-show="showModal" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

                <div class="overflow-y-auto p-6 sm:p-8 flex-1">
                    @if (request()->has('barcode'))
                        @if ($item)
                            <!-- Item Found -->
                            <div class="animate-[fadeSlideUp_0.4s_ease-out_both]">
                                <!-- Removed Top decorative bar -->

                                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-8">
                                    <div>
                                        <div
                                            class="text-[10px] text-slate-400 uppercase font-bold tracking-widest mb-1.5">
                                            DESCRIPTION</div>
                                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                                            {{ $item->product->name }}</h2>
                                        <div class="inline-flex items-center gap-2 mt-2">
                                            <span
                                                class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-xs font-mono-code font-semibold border border-slate-200">ID:
                                                {{ $item->product->sku }}</span>
                                        </div>
                                    </div>
                                    <div
                                        class="inline-flex flex-row sm:flex-col items-center sm:items-end justify-between sm:justify-start w-full sm:w-auto border-b sm:border-b-0 border-slate-100 pb-4 sm:pb-0">
                                        <div
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase tracking-wide border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            Tervalidasi
                                        </div>
                                        <span
                                            class="text-xs font-mono-code text-slate-400 sm:mt-2">{{ $item->created_at->format('d M Y, H:i') }}</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3 sm:gap-4 mb-6">
                                    <div
                                        class="p-4 sm:p-5 rounded-2xl bg-slate-50/80 border border-slate-100 transition-colors hover:bg-slate-50">
                                        <div
                                            class="text-[10px] text-slate-500 uppercase font-bold tracking-wider mb-2 flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            Lokasi Penyimpanan
                                        </div>
                                        <div class="text-lg sm:text-xl font-bold text-slate-800 break-words">
                                            {{ $item->location ? $item->location->name : 'Tanpa Lokasi' }}</div>
                                    </div>

                                    <div
                                        class="p-4 sm:p-5 rounded-2xl bg-emerald-50/50 border border-emerald-100/50 transition-colors hover:bg-emerald-50">
                                        <div
                                            class="text-[10px] text-emerald-600 uppercase font-bold tracking-wider mb-2 flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-emerald-500" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                            Kuantitas Tersedia
                                        </div>
                                        <div class="text-2xl sm:text-3xl font-black text-emerald-600">
                                            {{ $item->quantity }} <span
                                                class="text-sm font-semibold text-emerald-600/70 ml-0.5">Unit</span>
                                        </div>
                                    </div>
                                </div>

                                @if ($item->notes)
                                    <div
                                        class="mb-4 p-3 sm:p-4 rounded-2xl bg-amber-50/80 border border-amber-200/60 shadow-sm relative overflow-hidden group">
                                        <div
                                            class="text-[10px] text-amber-600 uppercase font-bold tracking-wider mb-2 flex items-center gap-1.5 relative z-10">
                                            Catatan / Instruksi Khusus</div>
                                        <p
                                            class="text-base sm:text-lg text-amber-900 font-medium relative z-10 leading-relaxed">
                                            {!! nl2br(e($item->notes)) !!}</p>
                                    </div>
                                @endif

                                <div
                                    class="p-5 sm:p-6 rounded-2xl bg-slate-900 text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-inner relative overflow-hidden">
                                    <div
                                        class="absolute -right-10 -top-10 w-40 h-40 bg-blue-500/10 rounded-full blur-3xl pointer-events-none">
                                    </div>
                                    <div class="text-center sm:text-left w-full relative z-10">
                                        <div
                                            class="text-[10px] text-slate-400 uppercase font-bold tracking-wider mb-2">
                                            Status Item</div>
                                        <div class="text-lg sm:text-xl font-medium text-slate-200">
                                            Order Ke-<span
                                                class="font-bold text-white">{{ $item->entry_number }}</span> dari
                                            <span class="font-bold text-blue-400">{{ $item->location->name }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @else
                            <!-- Item Not Found -->
                            <div class="text-center py-8 animate-[fadeIn_0.3s_ease-out_both]">
                                <div
                                    class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-red-100 text-red-500 mb-6">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <h2 class="text-2xl font-bold text-slate-900 mb-2">Data Tidak Ditemukan</h2>
                                <p class="text-slate-500 max-w-md mx-auto">Barcode <span
                                        class="font-mono-code font-bold text-slate-700 bg-slate-100 px-1.5 py-0.5 rounded">{{ request('barcode') }}</span>
                                    tidak terdaftar dalam sistem inventori kami. Pastikan scan dilakukan dengan benar
                                    atau periksa kembali fisik barcode.</p>
                            </div>
                        @endif
                    @endif
                </div>

                <!-- Sticky Footer -->
                <div
                    class="p-5 sm:p-6 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-end gap-3 shrink-0 rounded-b-3xl">
                    <button type="button" @click="closeResultModal()"
                        class="w-full sm:w-auto px-8 py-3 rounded-xl text-white bg-slate-800 border border-slate-700 font-bold hover:bg-slate-900 transition-colors shadow-md flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Tutup & Buka Kamera
                    </button>
                </div>
            </div>
        </div>

    </main>

    <!-- Script to keep focus on input and play sounds -->
    <script>
        // Audio Context for Beeps
        const audioCtx = new(window.AudioContext || window.webkitAudioContext)();

        function playBeep(type) {
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }

            const oscillator = audioCtx.createOscillator();
            const gainNode = audioCtx.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioCtx.destination);

            if (type === 'success') {
                // High pitch short beep
                oscillator.type = 'sine';
                oscillator.frequency.setValueAtTime(800, audioCtx.currentTime); // 800Hz
                gainNode.gain.setValueAtTime(0.5, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.1);
                oscillator.start();
                oscillator.stop(audioCtx.currentTime + 0.1);
            } else if (type === 'error') {
                // Low pitch buzz
                oscillator.type = 'sawtooth';
                oscillator.frequency.setValueAtTime(150, audioCtx.currentTime);
                gainNode.gain.setValueAtTime(0.5, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.3);
                oscillator.start();
                oscillator.stop(audioCtx.currentTime + 0.3);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('barcodeInput');
            if (input) {
                // Manual focus only to prevent mobile keyboard from popping up automatically
            }

            // Camera Scanner Logic
            const scanForm = document.getElementById('scanForm');
            const inputField = document.getElementById('barcodeInput');
            const readerWrapper = document.getElementById('reader-wrapper');
            const cameraBtnContainer = document.getElementById('cameraBtnContainer');
            const cameraBtn = document.getElementById('cameraBtn');
            const idleState = document.getElementById('idleState');
            let html5QrCode = null;

            window.startCamera = function() {
                if (!html5QrCode) {
                    html5QrCode = new Html5Qrcode("reader");
                }
                readerWrapper.classList.remove('hidden');
                if (cameraBtnContainer) cameraBtnContainer.style.display = 'none';
                if (idleState) idleState.classList.add('hidden');

                html5QrCode.start({
                        facingMode: "environment"
                    }, {
                        fps: 10,
                        qrbox: {
                            width: 250,
                            height: 250
                        },
                        aspectRatio: 1.0
                    },
                    (decodedText, decodedResult) => {
                        // On Success
                        playBeep('success');
                        inputField.value = decodedText;
                        html5QrCode.stop().then(() => {
                            scanForm.submit();
                        });
                    },
                    (errorMessage) => {
                        // On Error (ignore to avoid spam)
                    }
                ).catch((err) => {
                    console.warn("Camera start failed:", err);
                    if (cameraBtnContainer) cameraBtnContainer.style.display = 'flex';
                    readerWrapper.classList.add('hidden');
                    if (idleState) idleState.classList.remove('hidden');
                });
            }

            if (cameraBtn) {
                cameraBtn.addEventListener('click', () => {
                    startCamera();
                });
            }

            // Check if there's a result to play sound and render barcode
            @if (request()->has('barcode'))
                @if ($item)
                    playBeep('success');
                    // Barcode SVG has been removed
                @else
                    playBeep('error');
                @endif
            @endif
        });
    </script>

</body>

</html>
