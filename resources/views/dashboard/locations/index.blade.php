@extends('layouts.app')

@section('title', 'Master Data Lokasi - Barcoventory')

@section('content')
    <div class="space-y-6" x-data="{
        createModalOpen: {{ ($errors->any() && !old('_method')) ? 'true' : 'false' }},
        editModalOpen: false,
        editLocationId: '',
        editLocationName: '',
        editLocationUrl: '',
    
        deleteModalOpen: false,
        deleteLocationName: '',
        deleteFormAction: ''
    }">
        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <div class="text-xs font-mono-code text-blue-800 uppercase tracking-wider font-semibold">
                    [WAREHOUSE LOCATIONS]
                </div>
                <h1 class="text-2xl font-bold text-slate-900 mt-1">
                    Master Data Lokasi
                </h1>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block mr-2">
                    <span class="text-xs text-slate-500 font-mono-code block">TOTAL LOKASI TERDAFTAR</span>
                    <span class="text-xl font-bold text-slate-900 font-mono-code">{{ number_format($locations->total()) }}
                        Lokasi</span>
                </div>
                <a href="{{ route('locations.export') }}"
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
                    <span class="hidden sm:inline">Tambah Lokasi</span>
                    <span class="sm:hidden">Tambah</span>
                </button>
            </div>
        </div>

        <!-- FILTER & SEARCH BAR -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('locations.index') }}"
                class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
                
                <!-- KEYWORD SEARCH -->
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama lokasi..."
                    class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 bg-white">

                <button type="submit" class="btn btn-secondary">
                    Cari Lokasi
                </button>

                @if (request('search'))
                    <a href="{{ route('locations.index') }}" class="btn btn-secondary text-slate-500">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- MAIN TABLE LOKASI -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="inventory-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA LOKASI</th>
                            <th>KAPASITAS BARANG</th>
                            <th>TANGGAL DIBUAT</th>
                            <th class="text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($locations as $index => $location)
                            <tr>
                                <td class="font-mono-code text-xs text-slate-500">
                                    {{ $locations->firstItem() + $index }}
                                </td>
                                <td class="font-bold text-slate-900">
                                    {{ $location->name }}
                                </td>
                                <td>
                                    <span class="badge-pill {{ $location->items_count > 0 ? 'primary' : '' }}">
                                        {{ $location->items_count }} entri barang
                                    </span>
                                </td>
                                <td class="text-xs text-slate-500 font-mono-code">
                                    {{ $location->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <!-- EDIT BTN -->
                                        <button type="button"
                                            @click="editModalOpen = true; editLocationId = '{{ $location->id }}'; editLocationName = '{{ addslashes($location->name) }}'; editLocationUrl = '{{ route('locations.update', $location) }}'"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-300 transition-colors shadow-sm"
                                            title="Edit Master Lokasi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        <!-- DELETE BTN -->
                                        <button type="button"
                                            @click="deleteModalOpen = true; deleteLocationName = '{{ addslashes($location->name) }}'; deleteFormAction = '{{ route('locations.destroy', $location) }}'"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition-colors shadow-sm"
                                            title="Hapus Master Lokasi">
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
                                <td colspan="5" class="text-center py-10 text-slate-500">
                                    <div class="font-bold text-slate-700 mb-1">Belum ada data lokasi tercatat</div>
                                    <div class="text-xs">Gunakan tombol 'Tambah Lokasi' di atas untuk mendaftarkan titik pertama.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($locations->hasPages())
                <div class="px-5 py-4 border-t border-slate-200">
                    {{ $locations->links() }}
                </div>
            @endif
        </div>

        <!-- MODAL TAMBAH LOKASI -->
        <div x-show="createModalOpen" x-cloak class="modal-backdrop" @keydown.escape.window="createModalOpen = false">
            <div class="modal-box" @click.outside="createModalOpen = false">
                <div class="modal-header">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        <h4 class="font-bold text-slate-900 text-base">Tambah Master Lokasi Baru</h4>
                    </div>
                    <button type="button" @click="createModalOpen = false" class="text-slate-400 hover:text-slate-600">
                        &times;
                    </button>
                </div>
                <form action="{{ route('locations.store') }}" method="POST">
                    @csrf
                    <div class="modal-body space-y-4">
                        <div>
                            <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Nama Lokasi / Rak <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" required
                                placeholder="Contoh: Gudang A - Rak 101" value="{{ old('name') }}"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 bg-slate-50/50">
                            <p class="text-xs text-slate-400 mt-1">Nama harus unik dan belum terdaftar di sistem.</p>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-5 py-3 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-[11px] font-mono-code text-slate-400">MASTER // ENTRY</span>
                        <div class="flex gap-2">
                            <button type="button" @click="createModalOpen = false" class="btn btn-secondary">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Simpan Lokasi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT LOKASI -->
        <div x-show="editModalOpen" x-cloak class="modal-backdrop" @keydown.escape.window="editModalOpen = false">
            <div class="modal-box" @click.outside="editModalOpen = false">
                <div class="modal-header">
                    <h4 class="font-bold text-slate-900 text-base">Edit Nama Lokasi</h4>
                    <button type="button" @click="editModalOpen = false" class="text-slate-400 hover:text-slate-600">
                        &times;
                    </button>
                </div>
                <form :action="editLocationUrl" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Nama Lokasi Baru
                            </label>
                            <input type="text" name="name" x-model="editLocationName" required
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600">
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
                    <p class="text-sm text-slate-600 mb-1">Apakah Anda yakin ingin menghapus lokasi:</p>
                    <p class="text-sm font-bold text-red-700 font-mono-code mb-5" x-text="deleteLocationName"></p>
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
    </div>
@endsection
