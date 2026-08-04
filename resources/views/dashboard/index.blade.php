@extends('layouts.app')

@section('title', 'Beranda - Barcoventory Dashboard')

@section('content')
    <div class="space-y-6">
        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <div class="text-xs font-mono-code text-blue-800 uppercase tracking-wider font-semibold">
                    [OVERVIEW STATS]
                </div>
                <h1 class="text-2xl font-bold text-slate-900 mt-1">
                    Terminal Operasional Gudang
                </h1>
            </div>
        </div>

        <!-- STATS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-mono-code text-slate-500 uppercase tracking-wider">TOTAL UNIT STOK</span>
                    <span class="p-1.5 rounded bg-blue-50 text-blue-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </span>
                </div>
                <div class="text-3xl font-bold text-slate-900 mt-2 font-mono-code">
                    {{ number_format($totalQuantity) }}
                </div>
                <div class="text-xs text-slate-500 mt-1">Akumulasi kuantitas seluruh barang</div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-mono-code text-slate-500 uppercase tracking-wider">TOTAL ENTRI MASUK</span>
                    <span class="p-1.5 rounded bg-indigo-50 text-indigo-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </span>
                </div>
                <div class="text-3xl font-bold text-slate-900 mt-2 font-mono-code">
                    {{ number_format($totalItems) }} <span class="text-base font-normal text-slate-500">entri</span>
                </div>
                <div class="text-xs text-slate-500 mt-1">Dari {{ number_format($totalSku ?? 0) }} jenis SKU unik terdaftar
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-mono-code text-slate-500 uppercase tracking-wider">LOKASI GUDANG</span>
                    <span class="p-1.5 rounded bg-emerald-50 text-emerald-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                </div>
                <div class="text-3xl font-bold text-slate-900 mt-2 font-mono-code">
                    {{ number_format($totalLocations) }}
                </div>
                <div class="text-xs text-slate-500 mt-1">Master titik lokasi terdaftar</div>
            </div>
        </div>

        <!-- MAIN GRID SECTION -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- RECENT ACTIVITY TABLE (2 COLS) -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-base">Aktivitas & Perubahan Stok Terbaru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Daftar barang dengan pemutakhiran teraktif</p>
                    </div>
                    <a href="{{ route('items.index') }}" class="text-xs font-semibold text-blue-700 hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="inventory-table">
                        <thead>
                            <tr>
                                <th>ID PRODUK</th>
                                <th>DESCRIPTION</th>
                                <th>LOKASI</th>
                                <th>KUANTITAS</th>
                                <th>WAKTU MASUK</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentItems as $item)
                                <tr>
                                    <td>
                                        <span
                                            class="font-mono-code text-xs bg-slate-100 px-2 py-1 rounded text-slate-700 font-semibold">
                                            {{ $item->product->sku }}
                                        </span>
                                    </td>
                                    <td class="font-semibold text-slate-900">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span>{{ $item->product->name }}</span>
                                            @if ($item->entry_number > 1)
                                                <span
                                                    class="inline-flex items-center gap-1 bg-indigo-100 text-indigo-950 border border-indigo-300 text-[11px] font-mono-code font-bold px-2 py-0.5 rounded-md shadow-sm"
                                                    title="Entry ke-{{ $item->entry_number }} dari produk sebelumnya yang diinput di lokasi ini">
                                                    <svg class="w-3.5 h-3.5 text-indigo-700" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                                    </svg>
                                                    Entry Ke-{{ $item->entry_number }}
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 border border-slate-200 text-[10px] font-mono-code px-1.5 py-0.5 rounded"
                                                    title="Produk pertama untuk item ini di lokasi ini">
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
                                            class="font-mono-code font-bold {{ $item->quantity > 1 ? 'text-indigo-700 bg-indigo-50' : 'text-emerald-700 bg-emerald-50' }} px-2.5 py-1 rounded-full text-xs">
                                            {{ $item->quantity }} unit
                                        </span>
                                    </td>
                                    <td class="text-xs text-slate-500 font-mono-code">
                                        {{ $item->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-8 text-slate-500">
                                        Belum ada data barang tercatat di inventori.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- LOCATION DISTRIBUTION SIDEBAR (1 COL) -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">Kepadatan per Lokasi</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Jumlah entri stok di setiap titik</p>
                        </div>
                        <a href="{{ route('locations.index') }}"
                            class="text-xs font-semibold text-blue-700 hover:underline">
                            Kelola
                        </a>
                    </div>

                    <div class="space-y-3">
                        @forelse ($locationStats as $loc)
                            <div
                                class="flex items-center justify-between p-3 rounded-lg bg-slate-50 border border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                    <span class="font-medium text-sm text-slate-800">{{ $loc->name }}</span>
                                </div>
                                <span
                                    class="font-mono-code text-xs font-bold bg-white px-2.5 py-1 rounded border border-slate-200 text-slate-700">
                                    {{ $loc->items_count }} entri
                                </span>
                            </div>
                        @empty
                            <div class="text-center py-6 text-xs text-slate-400">
                                Belum ada master lokasi terdaftar.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-200 bg-blue-50/50 -mx-5 -mb-5 p-5 rounded-b-xl">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-xs text-blue-900">
                            <span class="font-bold">Info Deduplikasi Cerdas:</span> Jika barang dan lokasi yang sama
                            diinput kembali, sistem otomatis menaikkan stok dan memberi tahu hitungan ke-X, tanpa membuat
                            baris ganda.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
