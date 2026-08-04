@extends('layouts.app')

@section('title', 'Data Barang & Smart Deduplication - Barcoventory')

@section('content')
    <div class="space-y-6" x-data="{
        createModalOpen: {{ ($errors->any() && !old('_method')) || request('open_modal') ? 'true' : 'false' }},
        importModalOpen: false,
        barcodeModalOpen: false,
        modalItemName: '',
        modalItemId: '',
        modalBarcodeValue: '',
        modalLocationName: '',
        modalQuantity: '',
        modalPrintUrl: '',
        modalBarcodeType: '2d',
    
        editModalOpen: false,
        editItemId: '',
        editProductId: '',
        editProductName: '',
        editLocationId: '',
        editQuantity: '',
        editNotes: '',
        editItemUrl: '',
    
        deleteModalOpen: false,
        deleteItemName: '',
        deleteFormAction: '',
    
        createProductId: '{{ old('sku') }}',
        createProductName: '{{ old('product_name') }}',
        isLoadingSku: false,
    
        async checkSku(sku) {
            if (!sku || sku.trim() === '') {
                return;
            }
            this.isLoadingSku = true;
            try {
                const response = await fetch(`/dashboard/products/search?sku=${encodeURIComponent(sku)}`);
                const data = await response.json();
                if (data.success) {
                    this.createProductName = data.data.name;
                    // Also update edit form if needed, but here we focus on create
                    if (this.editModalOpen) {
                        this.editProductName = data.data.name;
                    }
                }
            } catch (e) {
                console.error('Error fetching SKU:', e);
            } finally {
                this.isLoadingSku = false;
            }
        },
    
        renderBarcode() {
            this.$nextTick(() => {
                const svg = document.getElementById('barcode-svg');
                const canvas = document.getElementById('qrcode-canvas');
                
                if (this.modalBarcodeType === '2d') {
                    if (canvas) canvas.style.display = 'none';
                    if (svg) svg.style.display = 'inline-block';
                    if (window.JsBarcode && this.modalBarcodeValue) {
                        JsBarcode('#barcode-svg', this.modalBarcodeValue, {
                            format: 'CODE128',
                            lineColor: '#0F172A',
                            width: 2.2,
                            height: 80,
                            displayValue: true,
                            fontSize: 14,
                            font: 'JetBrains Mono'
                        });
                    }
                } else {
                    if (svg) svg.style.display = 'none';
                    if (canvas) canvas.style.display = 'inline-block';
                    if (window.QRCode && this.modalBarcodeValue) {
                        var qrUrl = '{{ route("scan.search") }}?barcode=' + encodeURIComponent(this.modalBarcodeValue);
                        QRCode.toCanvas(canvas, qrUrl, {
                            width: 180,
                            margin: 2,
                            color: { dark: '#0F172A', light: '#FFFFFF' }
                        }, function(error) { if (error) console.error(error); });
                    }
                }
            });
        }
    }">
        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <div class="text-xs font-mono-code text-blue-800 uppercase tracking-wider font-semibold">
                    [ITEMS & INVENTORY]
                </div>
                <h1 class="text-2xl font-bold text-slate-900 mt-1">
                    Tools Monitoring
                </h1>
            </div>
            <div class="flex items-center gap-3">

                <button type="button" @click="importModalOpen = true"
                    class="btn px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg flex items-center gap-2 shadow-sm transition-colors">
                    <svg class="w-4 h-4 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    <span class="hidden sm:inline">Import</span>
                </button>
                <a href="{{ route('items.export', request()->query()) }}"
                    class="btn px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-lg flex items-center gap-2 shadow-sm transition-colors">
                    <svg class="w-4 h-4 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="hidden sm:inline">Export Excel</span>
                    <span class="sm:hidden">Excel</span>
                </a>
                <button type="button" @click="createModalOpen = true"
                    class="btn btn-primary py-2.5 px-4 shadow-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="hidden sm:inline">Tools Register</span>
                    <span class="sm:hidden">Tambah</span>
                </button>
            </div>
        </div>

        <!-- FILTER & SEARCH BAR -->
        <div
            class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('items.index') }}"
                class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
                <!-- FILTER LOKASI -->
                <select name="location_id"
                    class="px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white font-medium">
                    <option value="">Semua Lokasi</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" {{ request('location_id') == $location->id ? 'selected' : '' }}>
                            {{ $location->name }}
                        </option>
                    @endforeach
                </select>

                <!-- FILTER TANGGAL (CREATED_AT) -->
                <input type="date" name="date" value="{{ request('date') }}"
                    title="Filter berdasarkan tanggal masuk (created_at)"
                    class="px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white font-medium text-slate-700">

                <!-- KEYWORD SEARCH -->
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari Nama, SKU, atau Barcode..."
                    class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 bg-white">

                <button type="submit" class="btn btn-secondary">
                    Filter & Cari
                </button>

                @if (request('search') || request('location_id') || request('date'))
                    <a href="{{ route('items.index') }}" class="btn btn-secondary text-slate-500">
                        Reset
                    </a>
                @endif
            </form>

        </div>

        <!-- MAIN INVENTORY TABLE -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="inventory-table">
                    <thead>
                        <tr>
                            <th>ID PRODUK</th>
                            <th>DESCRIPTION</th>
                            <th>LOKASI</th>
                            <th>KUANTITAS (STOK)</th>
                            <th>BARCODE ID</th>
                            <th>TERAKHIR DIEDIT</th>
                            <th class="text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>
                                    <span
                                        class="font-mono-code text-xs font-bold bg-slate-100 text-slate-800 px-2 py-1 rounded">
                                        {{ $item->product->sku }}
                                    </span>
                                </td>
                                <td class="font-bold text-slate-900">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span>{{ $item->product->name }}</span>
                                        @if ($item->notes)
                                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" title="Ada Catatan">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        @endif
                                        @if ($item->entry_number > 1)
                                            <span
                                                class="inline-flex items-center gap-1 bg-indigo-100 text-indigo-950 border border-indigo-300 text-[11px] font-mono-code font-bold px-2 py-0.5 rounded-md shadow-sm"
                                                title="Entry ke-{{ $item->entry_number }} dari produk sebelumnya yang diinput di lokasi ini">
                                                <svg class="w-3.5 h-3.5 text-indigo-700" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                                </svg>
                                                Entry Ke-{{ $item->entry_number }}
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 border border-slate-200 text-[10px] font-mono-code px-1.5 py-0.5 rounded"
                                                title="Produk pertama yang diinput di lokasi ini">
                                                Entry Ke-1
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-pill primary">
                                        {{ $item->location ? $item->location->name : '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span
                                        class="font-mono-code font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full text-xs">
                                        {{ number_format($item->quantity) }} unit
                                    </span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono-code text-xs text-slate-600">
                                            {{ $item->barcode_value }}
                                        </span>
                                        <button type="button"
                                            @click="barcodeModalOpen = true; 
                                                    modalItemName = '{{ addslashes($item->product->name) }}'; 
                                                    modalItemId = '{{ addslashes($item->product->sku) }}'; 
                                                    modalBarcodeValue = '{{ addslashes($item->barcode_value) }}'; 
                                                    modalLocationName = '{{ addslashes($item->location ? $item->location->name : '') }}';
                                                    modalQuantity = '{{ $item->quantity }}';
                                                    modalPrintUrl = '{{ route('items.barcode-print', $item) }}';
                                                    renderBarcode()"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 transition-colors shadow-sm"
                                            title="Cetak Stiker Barcode">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                                <td class="text-xs text-slate-500 font-mono-code">
                                    <div class="font-bold text-slate-800">{{ $item->created_at->format('d/m/Y H:i') }}
                                    </div>
                                    <div class="text-[10px] text-slate-400">Update:
                                        {{ $item->updated_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <!-- EDIT BTN -->
                                        <button type="button"
                                            @click="editModalOpen = true;
                                                    editItemId = '{{ $item->id }}';
                                                    editProductId = '{{ addslashes($item->product->sku) }}';
                                                    editProductName = '{{ addslashes($item->product->name) }}';
                                                    editLocationId = '{{ $item->location_id }}';
                                                    editQuantity = '{{ $item->quantity }}';
                                                    editNotes = '{{ addslashes(str_replace(["\r", "\n"], ['', "\\n"], $item->notes ?? '')) }}';
                                                    editItemUrl = '{{ route('items.update', $item) }}'"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-300 transition-colors shadow-sm"
                                            title="Edit Data Barang">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        <!-- DELETE BTN -->
                                        <button type="button"
                                            @click="deleteModalOpen = true; deleteItemName = '{{ addslashes($item->product->name) }}'; deleteFormAction = '{{ route('items.destroy', $item) }}'"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition-colors shadow-sm"
                                            title="Hapus Data Barang">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-10 text-slate-500">
                                    <div class="font-bold text-slate-700 mb-1">Belum ada barang diinventarisir</div>
                                    <div class="text-xs">Gunakan form pencatatan di atas untuk mencatat barang pertama
                                        Anda.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($items->hasPages())
                <div class="px-5 py-4 border-t border-slate-200">
                    {{ $items->links() }}
                </div>
            @endif
        </div>

        <!-- MODAL PREVIEW BARCODE STIKER -->
        <div x-show="barcodeModalOpen" x-cloak class="modal-backdrop" @keydown.escape.window="barcodeModalOpen = false">
            <div class="modal-box max-w-md" @click.outside="barcodeModalOpen = false">
                <div class="modal-header">
                    <h4 class="font-bold text-slate-900 text-base">Stiker Barcode Inventori</h4>
                    <button type="button" @click="barcodeModalOpen = false" class="text-slate-400 hover:text-slate-600">
                        &times;
                    </button>
                </div>
                <div class="modal-body text-center space-y-4">
                    <!-- STIKER BOX -->
                    <div
                        class="p-5 rounded-xl border-2 border-dashed border-slate-300 bg-white shadow-sm inline-block w-full">
                        <div class="text-[11px] font-mono-code font-bold text-blue-900 tracking-wider">
                            BARCOVENTORY // WAREHOUSE LABEL
                        </div>
                        <div class="font-bold text-slate-900 text-lg mt-1" x-text="modalItemName"></div>
                        <div class="text-xs font-mono-code text-slate-500" x-text="'SKU ID: ' + modalItemId"></div>

                        <!-- TOGGLE BARCODE TYPE -->
                        <div class="flex justify-center gap-2 mt-4 mb-2">
                            <button type="button" @click="modalBarcodeType = '2d'; renderBarcode()" 
                                :class="modalBarcodeType === '2d' ? 'bg-[#0B2447] text-white border-[#0B2447]' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-slate-200'"
                                class="px-3 py-1.5 text-xs font-bold rounded-lg border transition-colors">
                                Barcode 2D
                            </button>
                            <button type="button" @click="modalBarcodeType = '3d'; renderBarcode()"
                                :class="modalBarcodeType === '3d' ? 'bg-[#0B2447] text-white border-[#0B2447]' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-slate-200'"
                                class="px-3 py-1.5 text-xs font-bold rounded-lg border transition-colors">
                                QR Code (3D)
                            </button>
                        </div>

                        <!-- BARCODE SVG & CANVAS -->
                        <div class="my-3 flex justify-center min-h-[100px] items-center">
                            <svg id="barcode-svg" class="max-w-full"></svg>
                            <canvas id="qrcode-canvas" style="display: none; max-width: 100%;"></canvas>
                        </div>

                        <div
                            class="flex items-center justify-between border-t border-slate-200 pt-2 text-xs font-mono-code">
                            <span class="text-slate-600" x-text="'LOC: ' + modalLocationName"></span>
                            <span class="font-bold text-indigo-700" x-text="'STOK: ' + modalQuantity + ' UNIT'"></span>
                        </div>
                    </div>

                    <p class="text-xs text-slate-500">
                        Format stiker siap tempel pada barang fisik atau rak gudang.
                    </p>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="barcodeModalOpen = false" class="btn btn-secondary">
                            Tutup
                        </button>
                        <a :href="modalPrintUrl + '?type=' + modalBarcodeType" target="_blank" class="btn btn-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Stiker (Print)
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL EDIT BARANG -->
        <div x-show="editModalOpen" x-cloak class="modal-backdrop" @keydown.escape.window="editModalOpen = false">
            <div class="modal-box" @click.outside="editModalOpen = false">
                <div class="modal-header">
                    <h4 class="font-bold text-slate-900 text-base">Edit Data Barang</h4>
                    <button type="button" @click="editModalOpen = false" class="text-slate-400 hover:text-slate-600">
                        &times;
                    </button>
                </div>
                <form :action="editItemUrl" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                ID Produk / SKU
                                <span x-show="isLoadingSku"
                                    class="text-blue-500 ml-2 animate-pulse text-[10px]">Mengecek...</span>
                            </label>
                            <input type="text" name="sku" x-model="editProductId" required
                                @input.debounce.500ms="checkSku(editProductId)"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono-code focus:outline-none focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Nama Produk
                            </label>
                            <input type="text" name="product_name" x-model="editProductName" required readonly
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-600 bg-slate-100 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Lokasi Gudang
                            </label>
                            <select name="location_id" x-model="editLocationId" required
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-600">
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Kuantitas (Stok Total)
                            </label>
                            <input type="number" name="quantity" x-model="editQuantity" required min="1"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono-code focus:outline-none focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Catatan Tambahan <span class="text-slate-400 font-normal">(Opsional)</span>
                            </label>
                            <textarea name="notes" x-model="editNotes" rows="3" placeholder="Tambahkan catatan khusus..."
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-600"></textarea>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-5 py-3 border-t border-slate-200 flex justify-end gap-2">
                        <button type="button" @click="editModalOpen = false" class="btn btn-secondary">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL TAMBAH BARANG / SMART DEDUPLICATION -->
        <div x-show="createModalOpen" x-cloak class="modal-backdrop" @keydown.escape.window="createModalOpen = false">
            <div class="modal-box" @click.outside="createModalOpen = false">
                <div class="modal-header">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        <h4 class="font-bold text-slate-900 text-base">Catat Barang Masuk (Stok Baru)</h4>
                    </div>
                    <button type="button" @click="createModalOpen = false" class="text-slate-400 hover:text-slate-600">
                        &times;
                    </button>
                </div>
                <form action="{{ route('items.store') }}" method="POST">
                    @csrf
                    <div class="modal-body space-y-4">

                        <!-- ID PRODUK / SKU -->
                        <div>
                            <label for="modal_product_id"
                                class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Tools ID <span class="text-red-500">*</span>
                                <span x-show="isLoadingSku"
                                    class="text-blue-500 ml-2 animate-pulse text-[10px]">Mengecek...</span>
                            </label>
                            <input type="text" name="sku" id="modal_product_id"
                                placeholder="Ketik SKU untuk memuat nama produk..." required x-model="createProductId"
                                @input.debounce.500ms="checkSku(createProductId)"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono-code focus:outline-none focus:ring-2 focus:ring-blue-600 bg-slate-50/50">
                        </div>

                        <!-- DESCRIPTION -->
                        <div>
                            <label for="modal_product_name"
                                class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                DESCRIPTION <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="product_name" id="modal_product_name" required
                                x-model="createProductName" readonly placeholder="Otomatis terisi dari SKU..."
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 bg-slate-100 cursor-not-allowed">
                        </div>

                        <!-- LOKASI GUDANG -->
                        <div>
                            <label for="modal_location_id"
                                class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Site Location <span class="text-red-500">*</span>
                            </label>
                            <select name="location_id" id="modal_location_id" required
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 bg-slate-50/50">
                                <option value="">-- Site --</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}"
                                        {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- KUANTITAS -->
                        <div>
                            <label for="modal_quantity"
                                class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Quantity <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="quantity" id="modal_quantity" required min="1"
                                value="{{ old('quantity', 1) }}"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono-code focus:outline-none focus:ring-2 focus:ring-blue-600 bg-slate-50/50">
                        </div>

                        <!-- CATATAN -->
                        <div>
                            <label for="modal_notes"
                                class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Remarks <span class="text-slate-400 font-normal">(Opsional)</span>
                            </label>
                            <textarea name="notes" id="modal_notes" rows="3" placeholder="Contoh: Barang cacat, garansi 1 tahun, dsb."
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-600 bg-slate-50/50">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="bg-slate-50 px-5 py-3 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-[11px] font-mono-code text-slate-400">INVENTORY // ENTRY</span>
                        <div class="flex gap-2">
                            <button type="button" @click="createModalOpen = false" class="btn btn-secondary">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                Simpan Barang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- DELETE CONFIRMATION MODAL -->
        <div x-show="deleteModalOpen" x-cloak class="modal-backdrop"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            @keydown.escape.window="deleteModalOpen = false">
            <div class="modal-box max-w-sm" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95" @click.outside="deleteModalOpen = false">
                <div class="p-6 text-center">
                    <div class="mx-auto flex items-center justify-center w-14 h-14 rounded-full bg-red-100 mb-4">
                        <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-1">Konfirmasi Hapus</h3>
                    <p class="text-sm text-slate-600 mb-1">Apakah Anda yakin ingin menghapus barang:</p>
                    <p class="text-sm font-bold text-red-700 font-mono-code mb-5" x-text="deleteItemName"></p>
                    <div class="flex items-center justify-center gap-3">
                        <button type="button" @click="deleteModalOpen = false" class="btn btn-secondary px-5">
                            Batal
                        </button>
                        <form :action="deleteFormAction" method="POST" class="m-0 p-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger px-5 inline-flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- MODAL IMPORT INVENTORY -->
        <div x-show="importModalOpen" x-cloak class="modal-backdrop" @keydown.escape.window="importModalOpen = false">
            <div class="modal-box" @click.outside="importModalOpen = false">
                <div class="modal-header">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        <h4 class="font-bold text-slate-900 text-base">Import Data Inventory</h4>
                    </div>
                    <button type="button" @click="importModalOpen = false" class="text-slate-400 hover:text-slate-600">
                        &times;
                    </button>
                </div>
                <form action="{{ route('items.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body space-y-4">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                            <h5 class="text-sm font-bold text-blue-800 mb-2">Petunjuk Import:</h5>
                            <ul class="list-disc list-inside text-xs text-blue-700 space-y-1">
                                <li>Pastikan kolom sesuai template (ID Produk / SKU, Nama Produk, Lokasi Gudang, Jumlah,
                                    Catatan).</li>
                                <li>Jika produk (SKU/Nama) atau lokasi belum ada, sistem akan membuatkannya.</li>
                                <li><a href="{{ route('items.template') }}"
                                        class="font-bold underline hover:text-blue-900">Download Template CSV</a></li>
                            </ul>
                        </div>
                        <div>
                            <label for="import_file"
                                class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Pilih File <span class="text-red-500">*</span>
                            </label>
                            <input type="file" name="file" id="import_file" required accept=".xlsx,.csv,.xls"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 bg-slate-50/50">
                        </div>
                    </div>

                    <div class="bg-slate-50 px-5 py-3 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-[11px] font-mono-code text-slate-400">INVENTORY // IMPORT</span>
                        <div class="flex gap-2">
                            <button type="button" @click="importModalOpen = false" class="btn btn-secondary">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary bg-blue-600 hover:bg-blue-700 text-white">
                                Proses Import
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
