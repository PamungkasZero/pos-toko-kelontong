@extends('layouts.app')

@section('title', 'Daftar Barang & Inventaris - Toko Kelontong Mandiri')

@section('content')
<div x-data="{
        showRestockModal: false,
        restockProduct: { id: null, code: '', name: '', stock: 0 },
        addStockAmount: 5,
        openRestock(product) {
            this.restockProduct = product;
            this.addStockAmount = 5;
            this.showRestockModal = true;
            this.$nextTick(() => {
                this.$refs.addStockInput?.focus();
                this.$refs.addStockInput?.select();
            });
        },
        closeRestock() {
            this.showRestockModal = false;
        }
     }"
     class="w-full max-w-7xl mx-auto px-6 py-5 space-y-5">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-black text-slate-900 tracking-tight">Daftar Barang & Inventaris</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola katalog barang kelontong, update stok cepat, dan pantau nilai aset toko.</p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto shrink-0">
            <!-- Tombol Ekspor Excel Hijau Excel (#1D6F42) -->
            <a href="{{ route('products.export') }}"
               class="h-9 px-3.5 rounded-md bg-[#1D6F42] hover:bg-[#155734] text-white text-xs font-bold transition-all duration-100 active:scale-95 shadow-xs flex items-center gap-1.5"
               title="Unduh seluruh data stok barang ke file Excel (.xlsx)">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Ekspor Excel (.xlsx)</span>
            </a>

            <!-- Tombol Tambah Barang Alfamart Blue (#0052A5) -->
            <a href="{{ route('products.create') }}"
               class="h-9 px-3.5 rounded-md bg-[#0052A5] hover:bg-[#003d7a] text-white text-xs font-bold transition-all duration-100 active:scale-95 shadow-xs flex items-center gap-1.5">
                <svg class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Barang</span>
            </a>
        </div>
    </div>

    <!-- 4 Kartu KPI Ringkas (Data Nyata Database) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
        <!-- KPI 1: Total SKU -->
        <div class="bg-white rounded-lg border border-slate-200 p-3.5 shadow-2xs hover:border-slate-300 hover:shadow-sm transition-all duration-150">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total SKU</span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-2xl font-black text-slate-900 tabular-nums">{{ $kpi['total_sku'] ?? 0 }}</span>
                <span class="text-xs text-slate-500 font-medium">Jenis Barang</span>
            </div>
        </div>

        <!-- KPI 2: Total Unit Stok -->
        <div class="bg-white rounded-lg border border-slate-200 p-3.5 shadow-2xs hover:border-slate-300 hover:shadow-sm transition-all duration-150">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Unit Fisik</span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-2xl font-black text-slate-900 tabular-nums">{{ number_format($kpi['total_stock_units'] ?? 0, 0, ',', '.') }}</span>
                <span class="text-xs text-slate-500 font-medium">Pcs di Toko</span>
            </div>
        </div>

        <!-- KPI 3: Stok Menipis (< 5) -->
        <div class="bg-white rounded-lg border {{ ($kpi['low_stock_count'] ?? 0) > 0 ? 'border-rose-300 bg-rose-50/40' : 'border-slate-200' }} p-3.5 shadow-2xs hover:border-slate-300 hover:shadow-sm transition-all duration-150">
            <span class="text-[11px] font-bold {{ ($kpi['low_stock_count'] ?? 0) > 0 ? 'text-[#D71920]' : 'text-slate-500' }} uppercase tracking-wider block">
                Stok Menipis (&lt; 5)
            </span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-2xl font-black {{ ($kpi['low_stock_count'] ?? 0) > 0 ? 'text-[#D71920]' : 'text-slate-900' }} tabular-nums">
                    {{ $kpi['low_stock_count'] ?? 0 }}
                </span>
                <span class="text-xs {{ ($kpi['low_stock_count'] ?? 0) > 0 ? 'text-[#D71920] font-bold' : 'text-slate-500' }}">
                    Perlu Restock
                </span>
            </div>
        </div>

        <!-- KPI 4: Nilai Inventaris -->
        <div class="bg-white rounded-lg border border-slate-200 p-3.5 shadow-2xs hover:border-slate-300 hover:shadow-sm transition-all duration-150">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Nilai Total Inventaris</span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-xl font-black text-[#0052A5] tabular-nums">@rupiah($kpi['inventory_value'] ?? 0)</span>
                <span class="text-xs text-slate-500 font-medium">Modal Aset</span>
            </div>
        </div>
    </div>

    <!-- Toolbar Filter, Pencarian, & Urutan -->
    <div class="bg-white rounded-lg border border-slate-200 p-3 shadow-2xs">
        <form method="GET" action="{{ route('products.index') }}" class="flex flex-col sm:flex-row items-center gap-2.5">
            <!-- Search Bar -->
            <div class="relative flex-1 w-full">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari kode SKU atau nama barang..."
                       class="w-full h-9 pl-9 pr-3 rounded-md border border-slate-300 text-xs focus:outline-none focus:border-[#0052A5] focus:ring-1 focus:ring-[#0052A5] transition bg-white text-slate-800" />
            </div>

            <!-- Filter Status Stok -->
            <div class="w-full sm:w-auto">
                <select name="status"
                        class="w-full sm:w-40 h-9 px-2.5 rounded-md border border-slate-300 text-xs font-semibold bg-white text-slate-800 focus:outline-none focus:border-[#0052A5]">
                    <option value="all" {{ ($status ?? 'all') === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="low_stock" {{ ($status ?? '') === 'low_stock' ? 'selected' : '' }}>Stok Menipis (&lt; 5)</option>
                    <option value="out_of_stock" {{ ($status ?? '') === 'out_of_stock' ? 'selected' : '' }}>Stok Habis (0)</option>
                </select>
            </div>

            <!-- Urutan -->
            <div class="w-full sm:w-auto">
                <select name="sort"
                        class="w-full sm:w-40 h-9 px-2.5 rounded-md border border-slate-300 text-xs font-semibold bg-white text-slate-800 focus:outline-none focus:border-[#0052A5]">
                    <option value="name" {{ ($sort ?? 'name') === 'name' ? 'selected' : '' }}>Nama A - Z</option>
                    <option value="stock_asc" {{ ($sort ?? '') === 'stock_asc' ? 'selected' : '' }}>Stok Terendah</option>
                    <option value="code" {{ ($sort ?? '') === 'code' ? 'selected' : '' }}>Kode SKU</option>
                </select>
            </div>

            <!-- Tombol Filter -->
            <button type="submit"
                    class="h-9 px-4 rounded-md bg-[#0052A5] hover:bg-[#003d7a] text-white text-xs font-bold transition-all duration-100 active:scale-95 flex items-center justify-center shrink-0">
                Terapkan
            </button>

            @if(filled($search) || ($status ?? 'all') !== 'all' || ($sort ?? 'name') !== 'name')
                <a href="{{ route('products.index') }}"
                   class="h-9 px-3 rounded-md border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition-all duration-100 active:scale-95 flex items-center justify-center shrink-0"
                   title="Reset seluruh filter">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Daftar Barang (Strict Retail Standard) -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                        <th class="py-3 px-4">Kode SKU</th>
                        <th class="py-3 px-4">Nama Barang</th>
                        <th class="py-3 px-4">Harga Satuan</th>
                        <th class="py-3 px-4">Stok Saat Ini</th>
                        <th class="py-3 px-4">Nilai Aset</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-blue-50/40 transition-colors duration-100">
                            <!-- Kolom 1: Kode SKU -->
                            <td class="py-3 px-4">
                                <span class="bg-slate-100 text-slate-700 font-mono text-[11px] px-2 py-0.5 rounded font-semibold inline-block border border-slate-200 tabular-nums">
                                    {{ $product->code }}
                                </span>
                            </td>

                            <!-- Kolom 2: Nama Barang -->
                            <td class="py-3 px-4 font-bold text-slate-900">
                                {{ $product->name }}
                            </td>

                            <!-- Kolom 3: Harga Satuan -->
                            <td class="py-3 px-4 font-extrabold text-[#0052A5] tabular-nums text-sm">
                                @rupiah($product->price)
                            </td>

                            <!-- Kolom 4: Stok -->
                            <td class="py-3 px-4 tabular-nums">
                                @if($product->stock <= 0)
                                    <span class="bg-slate-100 text-slate-500 font-bold px-2 py-0.5 rounded text-[11px] uppercase">
                                        Habis
                                    </span>
                                @elseif($product->isLowStock())
                                    <span class="bg-[#FEF2F2] text-[#D71920] border border-[#FECACA] font-bold px-2 py-0.5 rounded text-[11px]">
                                        Sisa {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="text-slate-700 font-bold text-xs">
                                        {{ $product->stock }} Unit
                                    </span>
                                @endif
                            </td>

                            <!-- Kolom 5: Nilai Aset -->
                            <td class="py-3 px-4 tabular-nums text-slate-700 font-semibold">
                                @rupiah($product->price * $product->stock)
                            </td>

                            <!-- Kolom 6: Aksi (Quick Restock + Edit + Hapus) -->
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Tombol Quick Restock (+ Stok) -->
                                    <button type="button"
                                            @click="openRestock({ id: {{ $product->id }}, code: '{{ addslashes($product->code) }}', name: '{{ addslashes($product->name) }}', stock: {{ $product->stock }} })"
                                            class="h-7 px-2.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-300 hover:bg-emerald-100 font-bold text-[11px] transition-all duration-100 active:scale-95 shadow-2xs flex items-center gap-1">
                                        <span>+ Stok</span>
                                    </button>

                                    <!-- Tombol Edit -->
                                    <a href="{{ route('products.edit', $product) }}"
                                       class="h-7 px-2.5 rounded border border-slate-300 bg-white text-slate-700 hover:border-[#0052A5] hover:text-[#0052A5] font-semibold text-[11px] transition-all duration-100 active:scale-95 shadow-2xs flex items-center">
                                        Edit
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('products.destroy', $product) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang {{ $product->name }}?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="h-7 px-2.5 rounded border border-rose-200 bg-rose-50 text-[#D71920] hover:bg-rose-100 font-semibold text-[11px] transition-all duration-100 active:scale-95 shadow-2xs flex items-center">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-4 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400">
                                    <p class="text-sm font-bold text-slate-700">
                                        {{ filled($search) ? 'Barang tidak ditemukan' : 'Belum ada data barang' }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-1 max-w-sm">
                                        {{ filled($search) ? 'Tidak ada barang yang cocok dengan kriteria pencarian/filter aktif.' : 'Tambahkan barang pertama Anda ke katalog toko kelontong.' }}
                                    </p>
                                    @if(filled($search) || ($status ?? 'all') !== 'all')
                                        <a href="{{ route('products.index') }}" class="mt-3 px-3 py-1.5 rounded-md border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition-all duration-100 active:scale-95">
                                            Reset Filter
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50 flex items-center justify-between text-xs text-slate-500">
                <div>
                    Menampilkan <span class="font-bold text-slate-800">{{ $products->firstItem() }}</span> - <span class="font-bold text-slate-800">{{ $products->lastItem() }}</span> dari <span class="font-bold text-slate-800">{{ $products->total() }}</span> barang
                </div>
                <div class="flex items-center gap-1">
                    @if ($products->onFirstPage())
                        <span class="px-2.5 py-1 rounded border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed font-medium text-xs">Sebelumnya</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="px-2.5 py-1 rounded border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 transition-all duration-100 active:scale-95 font-semibold text-xs">Sebelumnya</a>
                    @endif

                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="px-2.5 py-1 rounded border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 transition-all duration-100 active:scale-95 font-semibold text-xs">Selanjutnya</a>
                    @else
                        <span class="px-2.5 py-1 rounded border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed font-medium text-xs">Selanjutnya</span>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- MODAL QUICK RESTOCK INSTAN -->
    <div x-show="showRestockModal"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-[2px] flex items-center justify-center p-4"
         @keydown.escape.window="closeRestock()">
        <div x-show="showRestockModal"
             x-transition:enter="transition ease-out duration-180"
             x-transition:enter-start="scale-95 opacity-0"
             x-transition:enter-end="scale-100 opacity-100"
             x-transition:leave="transition ease-in duration-120"
             x-transition:leave-start="scale-100 opacity-100"
             x-transition:leave-end="scale-95 opacity-0"
             class="bg-white rounded-lg shadow-xl max-w-sm w-full overflow-hidden border border-slate-200"
             @click.outside="closeRestock()">
            <div class="bg-[#0052A5] text-white px-4 py-3 flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider">Tambah Stok Barang (Restock)</h3>
                <button type="button" @click="closeRestock()" class="text-white/80 hover:text-white font-bold">&times;</button>
            </div>

            <form :action="'/products/' + restockProduct.id + '/restock'" method="POST" class="p-4 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <span class="text-[11px] font-mono text-slate-400 block" x-text="restockProduct.code"></span>
                    <h4 class="text-sm font-bold text-slate-900" x-text="restockProduct.name"></h4>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Stok saat ini: <strong class="text-slate-900" x-text="restockProduct.stock + ' unit'"></strong>
                    </p>
                </div>

                <div>
                    <label for="add_stock" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1">
                        Jumlah Tambahan Stok (Unit) <span class="text-[#D71920]">*</span>
                    </label>
                    <input type="number"
                           id="add_stock"
                           name="add_stock"
                           x-ref="addStockInput"
                           x-model.number="addStockAmount"
                           min="1"
                           step="1"
                           required
                           class="w-full h-10 px-3 rounded-md border-2 border-slate-300 focus:border-[#0052A5] focus:outline-none text-base font-extrabold text-slate-900 tabular-nums" />
                    <p class="text-[11px] text-slate-400 mt-1">
                        Estimasi stok baru: <span class="font-bold text-emerald-700" x-text="(Number(restockProduct.stock || 0) + Number(addStockAmount || 0)) + ' unit'"></span>
                    </p>
                </div>

                <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button"
                            @click="closeRestock()"
                            class="h-9 px-3.5 rounded-md border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-all duration-100 active:scale-95">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-9 px-4 rounded-md bg-[#0052A5] hover:bg-[#003d7a] text-white text-xs font-bold shadow-xs transition-all duration-100 active:scale-95">
                        Simpan Tambah Stok
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
