@extends('layouts.app')

@section('title', 'Mesin Kasir - Toko Kelontong Mandiri')
@section('main_class', 'p-0 flex flex-col flex-1 overflow-hidden')

@section('content')
<div x-data="posCashier()"
     x-init="init()"
     @keydown.window="handleWindowShortcuts($event)"
     class="flex-1 flex flex-col lg:flex-row h-full min-h-0 overflow-hidden relative select-none">

    <!-- Toast Feedback Cepat (Quick Add Barcode / SKU) -->
    <div x-show="quickFeedback.show"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform -translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform -translate-y-2"
         :class="quickFeedback.isError ? 'bg-[#D71920] text-white' : 'bg-[#0052A5] text-white'"
         class="fixed top-16 left-1/2 transform -translate-x-1/2 z-50 px-5 py-2 rounded-md shadow-lg text-xs font-bold tracking-wide flex items-center gap-2 no-print">
        <span x-text="quickFeedback.message"></span>
    </div>

    <!-- Toast Stok Menipis Pasca-Checkout dengan Slide-In & Progress Bar -->
    <div x-show="showLowStockToast"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="translate-x-6 opacity-0"
         x-transition:enter-end="translate-x-0 opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="translate-x-0 opacity-100"
         x-transition:leave-end="translate-x-6 opacity-0"
         class="fixed top-16 right-6 z-50 max-w-sm w-full bg-white border border-rose-300 shadow-xl rounded-lg overflow-hidden no-print">
        <div class="p-4 flex items-start justify-between gap-3">
            <div class="flex-1 text-xs">
                <span class="bg-[#D71920] text-white text-[10px] font-extrabold uppercase px-1.5 py-0.5 rounded-sm">
                    PERINGATAN STOK
                </span>
                <p class="text-slate-600 mt-1">Barang berikut tersisa kurang dari 5 unit:</p>
                <ul class="mt-2 space-y-1">
                    <template x-for="item in lowStockAlerts" :key="item.id">
                        <li class="flex justify-between text-[#D71920] font-semibold">
                            <span x-text="item.name"></span>
                            <span class="tabular-nums font-bold" x-text="'Sisa: ' + item.stock"></span>
                        </li>
                    </template>
                </ul>
            </div>
            <button type="button" @click="showLowStockToast = false" class="text-slate-400 hover:text-slate-700 font-bold text-sm">
                &times;
            </button>
        </div>
        <!-- Garis Progress Toast yang Menyusut Mulus 8 Detik -->
        <div class="h-1 bg-rose-100 w-full overflow-hidden">
            <div class="h-full bg-[#D71920] animate-toast-progress"></div>
        </div>
    </div>

    <!-- KOLOM KIRI: Katalog Barang (~68-72%, Scroll Mandiri) -->
    <section class="flex-1 flex flex-col min-w-0 bg-[#F3F5F8] p-4 lg:p-5 overflow-hidden">

        <!-- Baris Toolbar: Pencarian Barcode/SKU Cepat + Segmented Filter Tabs -->
        <div class="mb-3.5 flex flex-col sm:flex-row items-center gap-2.5 shrink-0">
            <!-- Search Bar Fleksibel & Bersih -->
            <div class="relative flex-1 w-full">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text"
                       x-ref="searchInput"
                       x-model="searchQuery"
                       @keydown.enter.prevent="handleSearchEnter()"
                       placeholder="Cari nama atau kode barang..."
                       class="w-full h-10 pl-9 pr-9 rounded-md border border-slate-300 text-sm focus:outline-none focus:border-[#0052A5] focus:ring-1 focus:ring-[#0052A5] transition bg-white text-slate-900 shadow-2xs" />

                <!-- Clear Button -->
                <button type="button"
                        x-show="searchQuery.length > 0"
                        @click="searchQuery = ''; $refs.searchInput.focus();"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- 3 Tombol Filter Tab Berbasis Data Nyata Database (Angka Sinkron dengan Banner) -->
            <div class="flex items-center gap-1 shrink-0 w-full sm:w-auto bg-slate-200/80 p-0.5 rounded-md">
                <button type="button"
                        @click="activeTab = 'all'"
                        :class="activeTab === 'all' ? 'bg-[#0052A5] text-white font-bold shadow-xs' : 'text-slate-700 hover:text-slate-900 font-medium'"
                        class="px-3 py-1.5 rounded text-xs transition-all duration-150 active:scale-95 flex items-center gap-1.5">
                    <span>Semua</span>
                    <span class="text-[10px] tabular-nums font-semibold opacity-80" x-text="products.length"></span>
                </button>
                <button type="button"
                        @click="activeTab = 'available'"
                        :class="activeTab === 'available' ? 'bg-[#0052A5] text-white font-bold shadow-xs' : 'text-slate-700 hover:text-slate-900 font-medium'"
                        class="px-3 py-1.5 rounded text-xs transition-all duration-150 active:scale-95 flex items-center gap-1.5">
                    <span>Tersedia</span>
                    <span class="text-[10px] tabular-nums font-semibold opacity-80" x-text="products.filter(p => p.stock >= 5).length"></span>
                </button>
                <button type="button"
                        @click="activeTab = 'low_stock'"
                        :class="activeTab === 'low_stock' ? 'bg-[#D71920] text-white font-bold shadow-xs' : 'text-slate-700 hover:text-[#D71920] font-medium'"
                        class="px-3 py-1.5 rounded text-xs transition-all duration-150 active:scale-95 flex items-center gap-1.5">
                    <span>Stok Menipis</span>
                    <span :class="activeTab === 'low_stock' ? 'bg-white/20 text-white' : 'bg-rose-100 text-[#D71920]'"
                          class="px-1.5 py-0.2 rounded text-[10px] font-bold tabular-nums"
                          x-text="products.filter(p => p.stock < 5).length"></span>
                </button>
            </div>
        </div>

        <!-- Grid Produk Retail Alfamart (Scroll Area Kiri, 3-4 Kolom) -->
        <div class="flex-1 overflow-y-auto pr-1">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 pb-4">
                <template x-for="product in filteredProducts" :key="product.id">
                    <div @click="product.stock > 0 && addToCart(product)"
                         :class="{
                             'cursor-pointer hover:-translate-y-0.5 hover:border-[#0052A5] hover:shadow-md active:scale-[0.97]': product.stock > 0,
                             'cursor-not-allowed bg-slate-50/70 border-slate-200': product.stock <= 0,
                             'border-[#0052A5] ring-1 ring-[#0052A5] bg-blue-50/40': getCartQty(product.id) > 0,
                             'bg-white border-slate-200': getCartQty(product.id) === 0 && product.stock > 0,
                             'ring-2 ring-[#FFCC00] shadow-md': justAddedId === product.id
                         }"
                         class="group relative rounded-lg p-3 border transition-all duration-150 flex flex-col justify-between min-h-[120px]">

                        <!-- Active Cart Quantity Badge Pop Mikro (Pojok Kanan Atas) -->
                        <div x-show="getCartQty(product.id) > 0"
                             class="absolute -top-2 -right-2 w-5 h-5 rounded-full bg-[#0052A5] text-white text-[11px] font-bold flex items-center justify-center shadow-xs tabular-nums z-10 animate-badge-pop"
                             x-text="getCartQty(product.id)">
                        </div>

                        <!-- Baris Atas: SKU Monospace (Kiri) & Status Stok (Kanan) -->
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-mono font-medium text-slate-500 tracking-wide"
                                  x-text="product.code"></span>

                            <!-- Status Stok: Bersih, Rapi, TANPA Titik Bulat -->
                            <div>
                                <template x-if="product.stock <= 0">
                                    <span class="bg-slate-200 text-slate-700 text-[11px] font-semibold px-2 py-0.5 rounded">
                                        Habis
                                    </span>
                                </template>
                                <template x-if="product.stock > 0 && product.stock < 5">
                                    <span class="bg-[#FEF2F2] text-[#D71920] border border-[#FECACA] text-[11px] font-bold px-1.5 py-0.5 rounded tabular-nums">
                                        <span x-text="'Sisa ' + product.stock"></span>
                                    </span>
                                </template>
                                <template x-if="product.stock >= 5">
                                    <span class="text-slate-600 text-xs font-medium tabular-nums"
                                          x-text="'Stok ' + product.stock"></span>
                                </template>
                            </div>
                        </div>

                        <!-- Baris Tengah: Nama Barang Tegas -->
                        <h3 class="text-sm font-bold text-slate-900 leading-snug my-2 line-clamp-2 min-h-[2.5rem]"
                            x-text="product.name"></h3>

                        <!-- Baris Bawah: Harga Rupiah (Kiri) + Simbol '+' Minimalis Tanpa Kotak (Kanan) -->
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                            <span class="text-base font-extrabold text-[#0052A5] tabular-nums"
                                  x-text="formatRupiah(product.price)"></span>

                            <!-- Simbol '+' Minimalis (Fokus Mata ke Nama & Harga) -->
                            <span class="text-slate-300 group-hover:text-[#0052A5] text-lg font-medium transition-colors select-none leading-none">
                                +
                            </span>
                        </div>

                    </div>
                </template>
            </div>

            <!-- Empty State Pencarian / Filter -->
            <div x-show="filteredProducts.length === 0"
                 class="py-16 text-center text-slate-400">
                <div class="w-12 h-12 rounded-lg bg-slate-200/70 text-slate-500 flex items-center justify-center mx-auto mb-2.5">
                    <svg class="w-6 h-6 stroke-[1.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <p class="text-sm font-bold text-slate-700">Barang tidak ditemukan</p>
                <p class="text-xs text-slate-400 mt-0.5">Tidak ada produk yang cocok dengan pencarian atau filter aktif.</p>
            </div>
        </div>

    </section>

    <!-- KOLOM KANAN: Panel Pesanan / Keranjang Kasir (w-[400px] xl:w-[420px], Menempel Penuh Kanan) -->
    <aside class="w-full lg:w-[400px] xl:w-[420px] bg-white border-t lg:border-t-0 lg:border-l border-slate-200 flex flex-col justify-between shrink-0 h-full shadow-[-2px_0_4px_rgba(0,0,0,0.02)] z-20 overflow-hidden">

        <!-- Header Panel Pesanan (Title Case Alami) -->
        <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between shrink-0 bg-white">
            <div class="flex items-center gap-2">
                <h2 class="text-sm font-bold text-slate-900 tracking-tight">Pesanan</h2>
                <span class="px-2 py-0.5 rounded text-xs font-bold bg-[#0052A5] text-white tabular-nums animate-badge-pop"
                      x-text="cartTotalQuantity() + ' item'"></span>
            </div>
            <button type="button"
                    x-show="cart.length > 0"
                    @click="clearCart()"
                    class="text-xs font-bold text-[#D71920] hover:underline transition-all active:scale-95">
                Kosongkan
            </button>
        </div>

        <!-- Daftar Item Keranjang (Scrollable Area dengan x-transition Masuk/Keluar) -->
        <div class="flex-1 overflow-y-auto p-4 divide-y divide-slate-100">
            <template x-for="item in cart" :key="item.product_id">
                <div x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="py-2.5 first:pt-0 last:pb-0 flex flex-col gap-1">
                    <!-- Nama & Tombol Hapus -->
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex-1">
                            <span class="text-xs font-bold text-slate-900 leading-snug" x-text="item.name"></span>
                            <div class="text-[11px] text-slate-500 tabular-nums mt-0.5"
                                 x-text="'@ ' + formatRupiah(item.price)"></div>
                        </div>
                        <button type="button"
                                @click="removeFromCart(item.product_id)"
                                class="text-slate-300 hover:text-[#D71920] transition-colors p-1 active:scale-90"
                                title="Hapus item">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Subtotal & Stepper [- qty +] -->
                    <div class="flex items-center justify-between text-xs pt-1">
                        <span class="font-extrabold text-slate-900 tabular-nums text-sm"
                              x-text="formatRupiah(item.price * item.quantity)"></span>

                        <div class="flex items-center border border-slate-300 bg-slate-50 rounded p-0.5 shadow-2xs">
                            <button type="button"
                                    @click="decreaseQty(item.product_id)"
                                    class="w-6 h-6 flex items-center justify-center text-slate-700 hover:bg-white hover:text-slate-900 rounded transition text-xs font-black active:scale-90 active:bg-slate-200">
                                -
                            </button>
                            <span class="w-7 h-6 flex items-center justify-center text-xs font-black text-slate-900 tabular-nums select-none"
                                  x-text="item.quantity"></span>
                            <button type="button"
                                    @click="increaseQty(item.product_id)"
                                    :disabled="item.quantity >= item.stock"
                                    :class="{'opacity-30 cursor-not-allowed': item.quantity >= item.stock, 'hover:bg-white hover:text-slate-900 active:scale-90 active:bg-slate-200': item.quantity < item.stock}"
                                    class="w-6 h-6 flex items-center justify-center text-slate-700 rounded transition text-xs font-black">
                                +
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Keranjang Kosong State -->
            <div x-show="cart.length === 0"
                 class="h-44 flex flex-col items-center justify-center text-slate-400 text-center">
                <div class="w-10 h-10 rounded-md bg-slate-100 flex items-center justify-center mb-2 text-slate-400">
                    <svg class="w-5 h-5 stroke-[1.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <p class="text-xs font-bold text-slate-600">Keranjang masih kosong</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Pindai barcode atau ketuk barang dari katalog</p>
            </div>
        </div>

        <!-- Dock Pembayaran Alfamart Style di Bawah -->
        <div class="p-4 border-t border-slate-200 bg-slate-50 space-y-3 shrink-0">

            <!-- Error Banner -->
            <div x-show="errorMessage"
                 x-cloak
                 class="p-2 rounded-md bg-rose-50 border border-rose-300 text-[#D71920] text-xs font-semibold flex items-center justify-between">
                <span x-text="errorMessage"></span>
                <button type="button" @click="errorMessage = ''" class="text-rose-400 hover:text-rose-700 font-bold ml-2">&times;</button>
            </div>

            <!-- Baris Total Belanja Alfamart Kontras Tinggi (#0052A5) dengan Umpan Balik Micro-Bump -->
            <div :class="{ 'animate-price-bump': totalBump }"
                 class="bg-[#0052A5] text-white rounded-lg px-4 py-3 flex items-center justify-between shadow-2xs transition-transform">
                <span class="text-xs font-extrabold uppercase tracking-wider text-blue-100">Total Bayar</span>
                <span class="text-2xl font-black text-white tabular-nums tracking-tight"
                      x-text="formatRupiah(cartTotalAmount())"></span>
            </div>

            <!-- 5 Tuts Nominal Cepat Tactile: Tekan Fisik active:scale-[0.97] -->
            <div class="grid grid-cols-5 gap-1.5">
                <button type="button"
                        @click="setQuickPayment('exact')"
                        :disabled="cart.length === 0"
                        :class="paidAmount === cartTotalAmount() && cartTotalAmount() > 0 ? 'bg-[#FFCC00] border-[#EAB308] text-slate-950 font-black shadow-xs' : 'bg-white text-slate-700 border-slate-300 hover:border-[#0052A5] hover:text-[#0052A5] font-semibold'"
                        class="h-9 rounded-md border text-xs transition-all duration-100 flex items-center justify-center active:scale-[0.97] disabled:opacity-60 disabled:cursor-not-allowed">
                    Pas
                </button>
                <button type="button"
                        @click="setQuickPayment(10000)"
                        :disabled="cart.length === 0"
                        :class="paidAmount === 10000 && cartTotalAmount() > 0 ? 'bg-[#FFCC00] border-[#EAB308] text-slate-950 font-black shadow-xs' : 'bg-white text-slate-700 border-slate-300 hover:border-[#0052A5] hover:text-[#0052A5] font-semibold'"
                        class="h-9 rounded-md border text-xs transition-all duration-100 flex items-center justify-center active:scale-[0.97] disabled:opacity-60 disabled:cursor-not-allowed">
                    10rb
                </button>
                <button type="button"
                        @click="setQuickPayment(20000)"
                        :disabled="cart.length === 0"
                        :class="paidAmount === 20000 && cartTotalAmount() > 0 ? 'bg-[#FFCC00] border-[#EAB308] text-slate-950 font-black shadow-xs' : 'bg-white text-slate-700 border-slate-300 hover:border-[#0052A5] hover:text-[#0052A5] font-semibold'"
                        class="h-9 rounded-md border text-xs transition-all duration-100 flex items-center justify-center active:scale-[0.97] disabled:opacity-60 disabled:cursor-not-allowed">
                    20rb
                </button>
                <button type="button"
                        @click="setQuickPayment(50000)"
                        :disabled="cart.length === 0"
                        :class="paidAmount === 50000 && cartTotalAmount() > 0 ? 'bg-[#FFCC00] border-[#EAB308] text-slate-950 font-black shadow-xs' : 'bg-white text-slate-700 border-slate-300 hover:border-[#0052A5] hover:text-[#0052A5] font-semibold'"
                        class="h-9 rounded-md border text-xs transition-all duration-100 flex items-center justify-center active:scale-[0.97] disabled:opacity-60 disabled:cursor-not-allowed">
                    50rb
                </button>
                <button type="button"
                        @click="setQuickPayment(100000)"
                        :disabled="cart.length === 0"
                        :class="paidAmount === 100000 && cartTotalAmount() > 0 ? 'bg-[#FFCC00] border-[#EAB308] text-slate-950 font-black shadow-xs' : 'bg-white text-slate-700 border-slate-300 hover:border-[#0052A5] hover:text-[#0052A5] font-semibold'"
                        class="h-9 rounded-md border text-xs transition-all duration-100 flex items-center justify-center active:scale-[0.97] disabled:opacity-60 disabled:cursor-not-allowed">
                    100rb
                </button>
            </div>

            <!-- Input Uang Bayar (Rp) Bersih -->
            <div class="space-y-2">
                <div>
                    <label for="paid_input" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wide mb-1">
                        Uang Bayar (Rp)
                    </label>
                    <input type="number"
                           id="paid_input"
                           x-ref="paidInput"
                           x-model.number="paidAmount"
                           @keydown.enter.prevent="paidAmount >= cartTotalAmount() && cart.length > 0 && processCheckout()"
                           placeholder="0"
                           min="0"
                           step="1000"
                           class="w-full h-11 px-3.5 rounded-md border-2 border-slate-300 text-lg font-black tabular-nums text-slate-900 focus:outline-none focus:border-[#0052A5] transition bg-white shadow-xs" />
                </div>

                <!-- Tampilan Kembalian / Kekurangan -->
                <div class="bg-white border border-slate-200 rounded-md px-3.5 py-2 flex items-center justify-between text-xs">
                    <span class="text-slate-500 font-bold uppercase text-[10px] tracking-wider">Kembalian</span>
                    <div>
                        <template x-if="cartTotalAmount() > 0 && paidAmount >= cartTotalAmount()">
                            <span class="font-black text-emerald-700 text-base tabular-nums animate-price-bump"
                                  x-text="formatRupiah(cartChangeAmount())"></span>
                        </template>
                        <template x-if="cartTotalAmount() > 0 && paidAmount > 0 && paidAmount < cartTotalAmount()">
                            <span class="font-bold text-[#D71920] text-xs tabular-nums"
                                  x-text="'Kurang ' + formatRupiah(cartTotalAmount() - paidAmount)"></span>
                        </template>
                        <template x-if="paidAmount === 0 || cartTotalAmount() === 0">
                            <span class="font-semibold text-slate-400 text-xs">Rp 0</span>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Tombol CTA Utama: Alfamart Red (#D71920) dengan Tekan Tactile active:scale-[0.97] -->
            <button type="button"
                    @click="processCheckout()"
                    :disabled="isSubmitting || cart.length === 0 || paidAmount < cartTotalAmount()"
                    :class="{
                        'bg-[#D71920] hover:bg-[#B9151B] text-white shadow-md active:scale-[0.97] cursor-pointer': !isSubmitting && cart.length > 0 && paidAmount >= cartTotalAmount(),
                        'bg-slate-200 text-slate-400 cursor-not-allowed': isSubmitting || cart.length === 0 || paidAmount < cartTotalAmount()
                    }"
                    class="w-full min-h-[48px] rounded-lg font-extrabold text-sm transition-all duration-100 flex items-center justify-center gap-2 tracking-wide">
                <template x-if="isSubmitting">
                    <div class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span>Memproses...</span>
                    </div>
                </template>
                <template x-if="!isSubmitting">
                    <span x-text="cart.length > 0 ? 'Bayar (' + formatRupiah(cartTotalAmount()) + ')' : 'Bayar'"></span>
                </template>
            </button>

        </div>

    </aside>

    <!-- Modal Struk Transaksi -->
    @include('partials.receipt-modal')

</div>
@endsection

@push('scripts')
<script>
function posCashier() {
    return {
        // Data katalog awal dari server (menerima array murni atau koleksi)
        products: {!! json_encode(collect($products)->map(fn($p) => is_array($p) ? [
            'id' => (int) $p['id'],
            'code' => (string) $p['code'],
            'name' => (string) $p['name'],
            'price' => (int) $p['price'],
            'stock' => (int) $p['stock'],
        ] : [
            'id' => (int) $p->id,
            'code' => (string) $p->code,
            'name' => (string) $p->name,
            'price' => (int) $p->price,
            'stock' => (int) $p->stock,
        ])->values()) !!},

        searchQuery: '',
        activeTab: 'all', // 'all', 'available', 'low_stock'
        cart: [],
        paidAmount: 0,
        isSubmitting: false,
        errorMessage: '',

        // State Micro-Interaksi
        justAddedId: null,
        totalBump: false,

        // Feedback cepat barcode / SKU
        quickFeedback: {
            show: false,
            message: '',
            isError: false,
            timer: null
        },

        // State Modal Struk & Alert
        showReceiptModal: false,
        modalCloseLabel: 'Transaksi Baru',
        receipt: null,
        lowStockAlerts: [],
        showLowStockToast: false,

        init() {
            // Auto fokus ke pencarian saat kasir dibuka
            this.$nextTick(() => {
                this.$refs.searchInput?.focus();
            });
        },

        // Picu animasi bump mikro pada total belanja
        triggerTotalBump() {
            this.totalBump = true;
            setTimeout(() => {
                this.totalBump = false;
            }, 180);
        },

        // Handler shortcut keyboard global: F2, F8, Escape
        handleWindowShortcuts(e) {
            if (e.key === 'F2') {
                e.preventDefault();
                this.$refs.searchInput?.focus();
                this.$refs.searchInput?.select();
            } else if (e.key === 'F8') {
                e.preventDefault();
                this.$refs.paidInput?.focus();
                this.$refs.paidInput?.select();
            } else if (e.key === 'Escape') {
                if (this.showReceiptModal) {
                    this.closeReceiptModal();
                }
            }
        },

        // Kasir Cepat: Pindai Barcode / SKU + Enter
        handleSearchEnter() {
            const query = this.searchQuery.trim().toLowerCase();
            if (!query) return;

            // 1. Cocokkan persis kode barang (case-insensitive)
            let matched = this.products.find(p => p.code.toLowerCase() === query);

            // 2. Jika tidak cocok persis kode, cocokkan persis nama barang
            if (!matched) {
                matched = this.products.find(p => p.name.toLowerCase() === query);
            }

            // 3. Jika hanya menyisakan tepat 1 barang pada hasil pencarian
            if (!matched && this.filteredProducts.length === 1) {
                matched = this.filteredProducts[0];
            }

            if (matched) {
                if (matched.stock > 0) {
                    this.addToCart(matched);
                    this.searchQuery = '';
                    this.flashQuickFeedback(`"${matched.name}" ditambahkan ke keranjang.`);
                } else {
                    this.flashQuickFeedback(`Stok barang "${matched.name}" habis!`, true);
                }
            } else {
                this.flashQuickFeedback(`Barang dengan kode/kata kunci "${query}" tidak ditemukan.`, true);
            }
        },

        // Tampilkan pesan feedback visual singkat
        flashQuickFeedback(message, isError = false) {
            if (this.quickFeedback.timer) {
                clearTimeout(this.quickFeedback.timer);
            }
            this.quickFeedback.message = message;
            this.quickFeedback.isError = isError;
            this.quickFeedback.show = true;
            this.quickFeedback.timer = setTimeout(() => {
                this.quickFeedback.show = false;
            }, 2500);
        },

        // Dapatkan Qty Produk di Keranjang
        getCartQty(productId) {
            const item = this.cart.find(i => i.product_id === productId);
            return item ? item.quantity : 0;
        },

        // Filter produk client-side berdasarkan tab & search query (Sinkron dengan Banner: stock < 5)
        get filteredProducts() {
            let list = this.products;

            if (this.activeTab === 'available') {
                list = list.filter(p => p.stock >= 5);
            } else if (this.activeTab === 'low_stock') {
                list = list.filter(p => p.stock < 5);
            }

            if (this.searchQuery && this.searchQuery.trim() !== '') {
                const q = this.searchQuery.toLowerCase().trim();
                list = list.filter(p =>
                    p.name.toLowerCase().includes(q) || p.code.toLowerCase().includes(q)
                );
            }

            return list;
        },

        // Tambah produk ke keranjang dengan feedback kilat tepi kartu
        addToCart(product) {
            // Efek kilatan tepi singkat 220ms
            this.justAddedId = product.id;
            setTimeout(() => {
                if (this.justAddedId === product.id) {
                    this.justAddedId = null;
                }
            }, 220);

            const existing = this.cart.find(item => item.product_id === product.id);
            if (existing) {
                if (existing.quantity < product.stock) {
                    existing.quantity += 1;
                } else {
                    this.flashQuickFeedback(`Maksimal stok tercapai untuk "${product.name}".`, true);
                }
            } else {
                this.cart.push({
                    product_id: product.id,
                    code: product.code,
                    name: product.name,
                    price: product.price,
                    stock: product.stock,
                    quantity: 1
                });
            }
            this.triggerTotalBump();
            this.errorMessage = '';
        },

        // Kurangi qty
        decreaseQty(productId) {
            const item = this.cart.find(i => i.product_id === productId);
            if (!item) return;

            if (item.quantity > 1) {
                item.quantity -= 1;
            } else {
                this.removeFromCart(productId);
            }
            this.triggerTotalBump();
        },

        // Tambah qty
        increaseQty(productId) {
            const item = this.cart.find(i => i.product_id === productId);
            if (!item) return;

            if (item.quantity < item.stock) {
                item.quantity += 1;
                this.triggerTotalBump();
            }
        },

        // Hapus item dari keranjang
        removeFromCart(productId) {
            this.cart = this.cart.filter(i => i.product_id !== productId);
            this.triggerTotalBump();
        },

        // Kosongkan keranjang
        clearCart() {
            this.cart = [];
            this.paidAmount = 0;
            this.errorMessage = '';
            this.triggerTotalBump();
        },

        // Hitung total kuantitas item
        cartTotalQuantity() {
            return this.cart.reduce((sum, item) => sum + item.quantity, 0);
        },

        // Hitung total belanja
        cartTotalAmount() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },

        // Hitung kembalian
        cartChangeAmount() {
            return (this.paidAmount || 0) - this.cartTotalAmount();
        },

        // Tombol nominal cepat: Pas, 10rb, 20rb, 50rb, 100rb
        setQuickPayment(amount) {
            if (amount === 'exact') {
                this.paidAmount = this.cartTotalAmount();
            } else {
                this.paidAmount = Number(amount);
            }
        },

        // Format angka ke format Rupiah
        formatRupiah(number) {
            const num = Number(number) || 0;
            return 'Rp ' + num.toLocaleString('id-ID');
        },

        // Proses Checkout Atomik
        async processCheckout() {
            if (this.cart.length === 0 || this.paidAmount < this.cartTotalAmount()) {
                return;
            }

            this.isSubmitting = true;
            this.errorMessage = '';

            const payload = {
                items: this.cart.map(item => ({
                    product_id: item.product_id,
                    quantity: item.quantity
                })),
                paid_amount: this.paidAmount
            };

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                const response = await fetch('{{ route("pos.checkout") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || ''
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Terjadi kesalahan saat memproses checkout.');
                }

                // Sukses: perbarui stok pada katalog produk di layar
                if (data.updated_stocks) {
                    for (const [pId, newStock] of Object.entries(data.updated_stocks)) {
                        const target = this.products.find(p => p.id === Number(pId));
                        if (target) {
                            target.stock = Number(newStock);
                        }
                    }
                }

                // Munculkan toast jika ada barang yang kini stoknya < 5
                if (data.low_stock_alerts && data.low_stock_alerts.length > 0) {
                    this.lowStockAlerts = data.low_stock_alerts;
                    this.showLowStockToast = true;
                    setTimeout(() => {
                        this.showLowStockToast = false;
                    }, 8000);
                }

                // Buka modal struk
                this.receipt = data.receipt;
                this.modalCloseLabel = 'Transaksi Baru';
                this.showReceiptModal = true;

                // Kosongkan keranjang pesanan
                this.clearCart();

            } catch (err) {
                this.errorMessage = err.message || 'Gagal memproses transaksi.';
            } finally {
                this.isSubmitting = false;
            }
        },

        // Tutup modal struk
        closeReceiptModal() {
            this.showReceiptModal = false;
            this.receipt = null;
            this.$nextTick(() => {
                this.$refs.searchInput?.focus();
            });
        }
    }
}
</script>
@endpush
