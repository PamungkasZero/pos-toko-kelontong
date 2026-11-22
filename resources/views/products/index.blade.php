@extends('layouts.app')

@section('title', 'Daftar Barang - Toko Kelontong Mandiri')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Daftar Barang</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola katalog barang kelontong, harga, dan ketersediaan stok.</p>
        </div>
        <a href="{{ route('products.create') }}"
           class="min-h-[44px] px-5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold transition shadow-sm flex items-center justify-center gap-2 shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>+ Tambah Barang</span>
        </a>
    </div>

    <!-- Search Bar & Filter -->
    <div class="bg-white rounded-2xl border border-gray-100 p-3 shadow-sm">
        <form method="GET" action="{{ route('products.index') }}" class="flex items-center gap-2">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari kode atau nama barang..."
                       class="w-full h-11 pl-10 pr-4 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 transition bg-white" />
            </div>

            <button type="submit"
                    class="min-h-[44px] px-5 rounded-xl bg-gray-900 hover:bg-gray-800 text-white text-sm font-medium transition flex items-center justify-center shrink-0">
                Cari
            </button>

            @if(filled($search))
                <a href="{{ route('products.index') }}"
                   class="min-h-[44px] px-4 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 text-sm font-medium transition flex items-center justify-center shrink-0"
                   title="Reset pencarian">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Daftar Barang (Strict 5 Kolom) -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-[#F8F9FA]/60 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                        <th class="py-3.5 px-6">Kode</th>
                        <th class="py-3.5 px-6">Nama Barang</th>
                        <th class="py-3.5 px-6">Harga</th>
                        <th class="py-3.5 px-6">Stok</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50/70 transition">
                            <!-- Kolom 1: Kode -->
                            <td class="py-4 px-6 font-mono text-xs text-gray-500 tabular-nums">
                                {{ $product->code }}
                            </td>

                            <!-- Kolom 2: Nama Barang -->
                            <td class="py-4 px-6 font-semibold text-gray-900">
                                {{ $product->name }}
                            </td>

                            <!-- Kolom 3: Harga -->
                            <td class="py-4 px-6 font-bold text-orange-600 tabular-nums">
                                @rupiah($product->price)
                            </td>

                            <!-- Kolom 4: Stok -->
                            <td class="py-4 px-6 tabular-nums">
                                @if($product->isLowStock())
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-600 border border-red-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                        Stok menipis • {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="text-gray-700 font-medium">{{ $product->stock }}</span>
                                @endif
                            </td>

                            <!-- Kolom 5: Aksi -->
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('products.edit', $product) }}"
                                       class="text-xs font-semibold text-orange-600 hover:text-orange-700 transition">
                                        Edit
                                    </a>
                                    <span class="text-gray-300">|</span>
                                    <form action="{{ route('products.destroy', $product) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang {{ $product->name }}?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs font-semibold text-red-600 hover:text-red-700 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-6 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12 mb-3 stroke-[1.2]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    <p class="text-base font-semibold text-gray-700">
                                        {{ filled($search) ? 'Barang tidak ditemukan' : 'Belum ada data barang' }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1 max-w-sm">
                                        {{ filled($search) ? 'Tidak ada barang yang cocok dengan kata kunci "' . $search . '". Coba cari dengan kata kunci lain.' : 'Mulai dengan menambahkan barang pertama ke dalam katalog toko kelontong Anda.' }}
                                    </p>
                                    @if(filled($search))
                                        <a href="{{ route('products.index') }}" class="mt-4 px-4 py-2 rounded-xl border border-gray-200 text-xs font-medium text-gray-600 hover:bg-gray-50 transition">
                                            Reset Pencarian
                                        </a>
                                    @else
                                        <a href="{{ route('products.create') }}" class="mt-4 px-4 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold transition shadow-sm">
                                            + Tambah Barang Baru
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
            <div class="p-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                <div>
                    Menampilkan <span class="font-semibold text-gray-700">{{ $products->firstItem() }}</span> - <span class="font-semibold text-gray-700">{{ $products->lastItem() }}</span> dari <span class="font-semibold text-gray-700">{{ $products->total() }}</span> barang
                </div>
                <div class="flex items-center gap-1">
                    {{-- Previous Page Link --}}
                    @if ($products->onFirstPage())
                        <span class="px-3 py-1.5 rounded-lg border border-gray-100 text-gray-300 cursor-not-allowed">Sebelumnya</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50 transition">Sebelumnya</a>
                    @endif

                    {{-- Next Page Link --}}
                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50 transition">Selanjutnya</a>
                    @else
                        <span class="px-3 py-1.5 rounded-lg border border-gray-100 text-gray-300 cursor-not-allowed">Selanjutnya</span>
                    @endif
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
