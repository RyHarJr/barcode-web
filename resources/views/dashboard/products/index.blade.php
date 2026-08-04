@extends('layouts.app')

@section('title', 'Master Data Barang - Barcoventory')

@section('content')
    <div class="space-y-6" x-data="{
        createModalOpen: {{ $errors->any() && !old('_method') ? 'true' : 'false' }},
        importModalOpen: false,
        editModalOpen: false,
        editProductId: '',
        editProductName: '',
        editItemUrl: '',
    
        deleteModalOpen: false,
        deleteItemName: '',
        deleteFormAction: '',
    }">
        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <div class="text-xs font-mono-code text-blue-800 uppercase tracking-wider font-semibold">
                    [MASTER DATA]
                </div>
                <h1 class="text-2xl font-bold text-slate-900 mt-1">
                    Master List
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
                <a href="{{ route('products.export', request()->query()) }}"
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
                    <span class="hidden sm:inline">Tambah Master</span>
                    <span class="sm:hidden">Tambah</span>
                </button>
            </div>
        </div>

        <!-- FILTER & SEARCH BAR -->
        <div
            class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('products.index') }}"
                class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">

                <!-- KEYWORD SEARCH -->
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama atau SKU..."
                    class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 bg-white">

                <button type="submit" class="btn btn-secondary">
                    Cari
                </button>

                @if (request('search'))
                    <a href="{{ route('products.index') }}" class="btn btn-secondary text-slate-500">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- MAIN TABLE -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="inventory-table">
                    <thead>
                        <tr>
                            <th>ID PRODUK / SKU</th>
                            <th>DESCRIPTION</th>
                            <th>TGL DITAMBAHKAN</th>
                            <th class="text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>
                                    <span
                                        class="font-mono-code text-xs font-bold bg-slate-100 text-slate-800 px-2 py-1 rounded">
                                        {{ $product->sku }}
                                    </span>
                                </td>
                                <td class="font-bold text-slate-900">
                                    {{ $product->name }}
                                </td>
                                <td class="text-xs text-slate-500 font-mono-code">
                                    <div class="font-bold text-slate-800">{{ $product->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <!-- EDIT BTN -->
                                        <button type="button"
                                            @click="editModalOpen = true;
                                                    editProductId = '{{ addslashes($product->sku) }}';
                                                    editProductName = '{{ addslashes($product->name) }}';
                                                    editItemUrl = '{{ route('products.update', $product) }}'"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-300 transition-colors shadow-sm"
                                            title="Edit Data Barang">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        <!-- DELETE BTN -->
                                        <button type="button"
                                            @click="deleteModalOpen = true; deleteItemName = '{{ addslashes($product->name) }}'; deleteFormAction = '{{ route('products.destroy', $product) }}'"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition-colors shadow-sm"
                                            title="Hapus Data Barang">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-10 text-slate-500">
                                    <div class="font-bold text-slate-700 mb-1">Belum ada Master Barang</div>
                                    <div class="text-xs">Klik tombol "Tambah Master" untuk mencatat katalog barang baru.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="px-5 py-4 border-t border-slate-200">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

        <!-- MODAL EDIT BARANG -->
        <div x-show="editModalOpen" x-cloak class="modal-backdrop" @keydown.escape.window="editModalOpen = false">
            <div class="modal-box" @click.outside="editModalOpen = false">
                <div class="modal-header">
                    <h4 class="font-bold text-slate-900 text-base">Edit Master Barang</h4>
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
                                ID Produk / SKU <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="sku" x-model="editProductId" required
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono-code focus:outline-none focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Nama Produk <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" x-model="editProductName" required
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-600">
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

        <!-- MODAL TAMBAH BARANG -->
        <div x-show="createModalOpen" x-cloak class="modal-backdrop" @keydown.escape.window="createModalOpen = false">
            <div class="modal-box" @click.outside="createModalOpen = false">
                <div class="modal-header">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        <h4 class="font-bold text-slate-900 text-base">Tambah Master Barang</h4>
                    </div>
                    <button type="button" @click="createModalOpen = false" class="text-slate-400 hover:text-slate-600">
                        &times;
                    </button>
                </div>
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    <div class="modal-body space-y-4">

                        <!-- ID PRODUK / SKU -->
                        <div>
                            <label for="modal_product_id"
                                class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                ID Produk / SKU <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="sku" id="modal_product_id" placeholder="Contoh: SKU-1001"
                                value="{{ old('sku') }}" required
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono-code focus:outline-none focus:ring-2 focus:ring-blue-600 bg-slate-50/50">
                        </div>

                        <!-- DESCRIPTION -->
                        <div>
                            <label for="modal_product_name"
                                class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Nama Produk <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="modal_product_name" required
                                placeholder="Contoh: Monitor Dell 24 Inch" value="{{ old('name') }}"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 bg-slate-50/50">
                        </div>
                    </div>

                    <div class="bg-slate-50 px-5 py-3 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-[11px] font-mono-code text-slate-400">MASTER // DATA</span>
                        <div class="flex gap-2">
                            <button type="button" @click="createModalOpen = false" class="btn btn-secondary">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Simpan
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
                    <p class="text-sm text-slate-600 mb-1">Apakah Anda yakin ingin menghapus Master Barang:</p>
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
        <!-- MODAL IMPORT BARANG -->
        <div x-show="importModalOpen" x-cloak class="modal-backdrop" @keydown.escape.window="importModalOpen = false">
            <div class="modal-box" @click.outside="importModalOpen = false">
                <div class="modal-header">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        <h4 class="font-bold text-slate-900 text-base">Import Master Barang</h4>
                    </div>
                    <button type="button" @click="importModalOpen = false" class="text-slate-400 hover:text-slate-600">
                        &times;
                    </button>
                </div>
                <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body space-y-4">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                            <h5 class="text-sm font-bold text-blue-800 mb-2">Petunjuk Import:</h5>
                            <ul class="list-disc list-inside text-xs text-blue-700 space-y-1">
                                <li>Gunakan format file <strong>.xlsx</strong> atau <strong>.csv</strong>.</li>
                                <li>Pastikan kolom sesuai dengan template (ID Produk / SKU, Nama Produk).</li>
                                <li><a href="{{ route('products.template') }}"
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
                        <span class="text-[11px] font-mono-code text-slate-400">MASTER // IMPORT</span>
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
