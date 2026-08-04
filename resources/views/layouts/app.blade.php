<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Barcoventory - Manajemen Inventori Barcode')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.1/build/qrcode.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>

<body class="min-h-screen bg-[#F8FAFC] pb-16 lg:pb-0 flex flex-col">

    <!-- DESKTOP SIDEBAR -->
    <aside
        class="hidden lg:flex flex-col w-64 fixed inset-y-0 left-0 z-50 bg-gradient-to-b from-[#0B2447] to-[#071931] border-r border-[#1E3A8A] shadow-[4px_0_24px_rgba(11,36,71,0.15)] text-white transition-all duration-300">
        <!-- Brand / Logo -->
        <div class="px-6 py-8 border-b border-white/10">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-white no-underline group">
                <div
                    class="w-10 h-10 rounded-lg bg-white/10 border border-white/20 flex items-center justify-center font-bold text-lg tracking-wider font-mono-code group-hover:bg-blue-500/20 transition-colors">
                    BV
                </div>
                <div>
                    <div class="font-bold text-lg leading-tight tracking-wide">BARCOVENTORY</div>
                    <div class="text-[10px] text-blue-300 font-mono-code opacity-90 tracking-widest mt-0.5">TRACKER SYS
                    </div>
                </div>
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <div class="text-xs font-bold text-blue-300/50 uppercase tracking-widest mb-4 px-2 font-mono-code">Main Menu
            </div>

            <a href="{{ route('dashboard') }}"
                class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Beranda
            </a>

            <a href="{{ route('locations.index') }}"
                class="sidebar-link {{ request()->routeIs('locations.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                Master Lokasi
            </a>

            <a href="{{ route('products.index') }}"
                class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                Master Barang
            </a>

            <a href="{{ route('items.index') }}"
                class="sidebar-link {{ request()->routeIs('items.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                Data Inventory
            </a>
        </nav>

        <!-- User Profile & Logout -->
        @auth
            <div class="p-4 border-t border-white/10 bg-black/10">
                <div
                    class="flex items-center justify-between bg-white/5 border border-white/10 rounded-xl p-3 hover:bg-white/10 transition-colors">
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center gap-3 overflow-hidden flex-1 group no-underline">
                        <div
                            class="w-8 h-8 rounded-full bg-blue-500/20 border border-blue-400/30 flex items-center justify-center flex-shrink-0 group-hover:bg-blue-500/30 transition-colors">
                            <svg class="w-4 h-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-[10px] text-blue-200 font-mono-code leading-none mb-1">OPERATOR</div>
                            <div
                                class="text-sm font-bold text-white leading-none truncate pr-2 group-hover:text-blue-100 transition-colors">
                                {{ auth()->user()->name }}</div>
                        </div>
                    </a>
                </div>
            </div>
        @endauth
    </aside>

    <!-- CONTENT WRAPPER -->
    <div class="flex-1 flex flex-col min-w-0 lg:pl-64">

        <!-- MOBILE HEADER & DESKTOP STATUS BAR -->
        <header
            class="relative z-10 bg-white/80 backdrop-blur-md border-b border-slate-200 shadow-sm lg:bg-transparent lg:border-none lg:shadow-none lg:backdrop-blur-none">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between lg:justify-end">
                <!-- Mobile Logo -->
                <div class="flex items-center gap-3 lg:hidden">
                    <div
                        class="w-8 h-8 rounded-lg bg-[#0B2447] text-white flex items-center justify-center font-bold text-sm tracking-wider font-mono-code">
                        BV
                    </div>
                    <div class="font-bold text-slate-800 leading-none">BARCOVENTORY</div>
                </div>

                <!-- Status Badge -->
                <div
                    class="station-badge !bg-white !border-slate-200 !text-slate-600 shadow-sm lg:!bg-[#0B2447] lg:!border-[#1E3A8A] lg:!text-white lg:shadow-md transition-colors">
                    <span class="pulse-dot"></span>
                    <span class="hidden sm:inline">STATION: MASTER_INVENTORY // ACTIVE</span>
                    <span class="sm:hidden font-bold">ONLINE</span>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT AREA -->
        <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <!-- TOAST NOTIFICATIONS MOVED TO END OF BODY -->

            @yield('content')
        </main>

        <!-- FOOTER -->
        <footer
            class="border-t border-slate-200 bg-white py-4 text-center text-xs text-slate-500 font-mono-code mt-auto">
            <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
                <div>BARCOVENTORY v1.0 // SISTEM INVENTORI BARCODE</div>
                <div class="text-slate-400">Laravel Monolith // MySQL Storage</div>
            </div>
        </footer>
    </div> <!-- END CONTENT WRAPPER -->

    <!-- MOBILE BOTTOM NAVIGATION BAR -->
    <nav
        class="mobile-bottom-nav fixed bottom-0 left-0 right-0 z-40 bg-[#0B2447] border-t border-white/10 px-2 py-2 items-center justify-around shadow-[0_-4px_25px_rgba(0,0,0,0.5)] backdrop-blur-md">
        <!-- BERANDA -->
        <a href="{{ route('dashboard') }}"
            class="flex flex-col items-center justify-center py-1 px-3 rounded-lg transition-all duration-200 {{ request()->routeIs('dashboard') ? 'text-blue-400 font-bold' : 'text-slate-400 hover:text-white' }}">
            <svg class="w-6 h-6 mb-1 {{ request()->routeIs('dashboard') ? 'text-blue-400' : 'text-slate-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="text-[11px] tracking-wide font-mono-code">Beranda</span>
        </a>

        <!-- MASTER LOKASI -->
        <a href="{{ route('locations.index') }}"
            class="flex flex-col items-center justify-center py-1 px-3 rounded-lg transition-all duration-200 {{ request()->routeIs('locations.*') ? 'text-blue-400 font-bold' : 'text-slate-400 hover:text-white' }}">
            <svg class="w-6 h-6 mb-1 {{ request()->routeIs('locations.*') ? 'text-blue-400' : 'text-slate-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span class="text-[11px] tracking-wide font-mono-code">Lokasi</span>
        </a>

        <!-- MASTER BARANG -->
        <a href="{{ route('products.index') }}"
            class="flex flex-col items-center justify-center py-1 px-3 rounded-lg transition-all duration-200 {{ request()->routeIs('products.*') ? 'text-blue-400 font-bold' : 'text-slate-400 hover:text-white' }}">
            <svg class="w-6 h-6 mb-1 {{ request()->routeIs('products.*') ? 'text-blue-400' : 'text-slate-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <span class="text-[11px] tracking-wide font-mono-code">Barang</span>
        </a>

        <!-- DATA INVENTORY -->
        <a href="{{ route('items.index') }}"
            class="flex flex-col items-center justify-center py-1 px-3 rounded-lg transition-all duration-200 {{ request()->routeIs('items.*') ? 'text-blue-400 font-bold' : 'text-slate-400 hover:text-white' }}">
            <svg class="w-6 h-6 mb-1 {{ request()->routeIs('items.*') ? 'text-blue-400' : 'text-slate-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
            <span class="text-[11px] tracking-wide font-mono-code">Inventory</span>
        </a>

        <!-- PROFIL MOBILE -->
        <a href="{{ route('profile.edit') }}"
            class="flex flex-col items-center justify-center py-1 px-3 rounded-lg transition-all duration-200 {{ request()->routeIs('profile.edit') ? 'text-blue-400 font-bold' : 'text-slate-400 hover:text-white' }}">
            <svg class="w-6 h-6 mb-1 {{ request()->routeIs('profile.edit') ? 'text-blue-400' : 'text-slate-400' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span class="text-[11px] tracking-wide font-mono-code">Profil</span>
        </a>
    </nav>

    <!-- TOAST NOTIFICATIONS -->
    <div class="fixed top-4 left-4 right-4 sm:left-auto sm:right-4 z-[9999] flex flex-col gap-3 pointer-events-none sm:max-w-md sm:w-full"
        id="toast-container">
        @if (session('success_dedup'))
            <div x-data="{ show: false }" x-show="show" x-cloak x-init="$nextTick(() => { show = true;
                setTimeout(() => show = false, 5000) })"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 translate-x-12 scale-95"
                x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                x-transition:leave-end="opacity-0 translate-x-12 scale-95"
                class="pointer-events-auto bg-white rounded-xl border border-emerald-200 shadow-md p-4 flex items-start gap-3">
                <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-xs tracking-wide text-emerald-800 uppercase font-mono-code mb-0.5">
                        Berhasil Disimpan</div>
                    <div class="text-sm text-slate-700 font-medium leading-snug">{{ session('success_dedup') }}</div>
                </div>
                <button @click="show = false"
                    class="flex-shrink-0 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if (session('success'))
            <div x-data="{ show: false }" x-show="show" x-cloak x-init="$nextTick(() => { show = true;
                setTimeout(() => show = false, 5000) })"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 translate-x-12 scale-95"
                x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                x-transition:leave-end="opacity-0 translate-x-12 scale-95"
                class="pointer-events-auto bg-white rounded-xl border border-emerald-200 shadow-md p-4 flex items-start gap-3">
                <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-xs tracking-wide text-emerald-800 uppercase font-mono-code mb-0.5">
                        Berhasil</div>
                    <div class="text-sm text-slate-700 font-medium leading-snug">{{ session('success') }}</div>
                </div>
                <button @click="show = false"
                    class="flex-shrink-0 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: false }" x-show="show" x-cloak x-init="$nextTick(() => { show = true;
                setTimeout(() => show = false, 5000) })"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 translate-x-12 scale-95"
                x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                x-transition:leave-end="opacity-0 translate-x-12 scale-95"
                class="pointer-events-auto bg-white rounded-xl border border-red-200 shadow-md p-4 flex items-start gap-3">
                <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-red-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-xs tracking-wide text-red-800 uppercase font-mono-code mb-0.5">Gagal
                        Memproses</div>
                    <div class="text-sm text-slate-700 font-medium leading-snug">{{ session('error') }}</div>
                </div>
                <button @click="show = false"
                    class="flex-shrink-0 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div x-data="{ show: false }" x-show="show" x-cloak x-init="$nextTick(() => { show = true;
                setTimeout(() => show = false, 5000) })"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 translate-x-12 scale-95"
                x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                x-transition:leave-end="opacity-0 translate-x-12 scale-95"
                class="pointer-events-auto bg-white rounded-xl border border-red-200 shadow-md p-4 flex items-start gap-3">
                <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-red-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-xs tracking-wide text-red-800 uppercase font-mono-code mb-0.5">Validasi
                        Gagal</div>
                    <ul class="text-sm text-slate-700 font-medium leading-snug list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button @click="show = false"
                    class="flex-shrink-0 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif
    </div>

    @stack('scripts')
</body>

</html>
