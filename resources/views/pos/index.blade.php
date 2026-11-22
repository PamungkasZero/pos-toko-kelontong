@extends('layouts.app')

@section('title', 'Kasir - Toko Kelontong Mandiri')
@section('main_class', 'p-0 flex flex-col flex-1 overflow-hidden')

@section('content')
<div x-data="posCashier()"
     x-init="init()"
     class="flex-1 flex flex-col lg:flex-row h-full min-h-[calc(100vh-4rem)] overflow-hidden relative">

    <!-- Toast Stok Menipis Pasca-Checkout (Pojok Kanan Atas) -->
    <div x-show="showLowStockToast"
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform translate-y-2"
         class="fixed top-5 right-5 z-50 max-w-sm w-full bg-white border border-red-200 shadow-xl rounded-2xl p-4 no-print">
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-full bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div class="flex-1 text-xs">
                <p class="font-bold text-gray-900">Pemberitahuan Stok Menipis</p>
                <p class="text-gray-500 mt-0.5">Barang berikut tersisa kurang dari 5 pcs:</p>
                <ul class="mt-2 space-y-1">
                    <template x-for="item in lowStockAlerts" :key="item.id">
                        <li class="flex justify-between text-red-600 font-medium">
                            <span x-text="item.name"></span>
                            <span class="tabular-nums font-bold" x-text="'Sisa: ' + item.stock"></span>
                        </li>
                    </template>
                </ul>
            </div>
            <button type="button" @click="showLowStockToast = false" class="text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- KOLOM KIRI: Katalog Barang (~65%) -->
    <section class="flex-1 flex flex-col min-w-0 bg-[#F8F9FA] p-6 lg:p-8 overflow-y-auto">

        <!-- Search Bar Instan -->
        <div class="mb-6">
            <div class="relative max-w-xl">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text"
                       x-model="searchQuery"
                       placeholder="Cari nama atau kode barang..."
                       class="w-full h-12 pl-11 pr-4 rounded-2xl border border-gray-200/90 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 transition bg-white shadow-sm" />
                <button type="button"
                        x-show="searchQuery.length > 0"
                        @click="searchQuery = ''"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Grid Produk (3 Kolom Desktop / 2 Kolom Tablet) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            <template x-for="product in filteredProducts" :key="product.id">
                <div @click="product.stock > 0 && addToCart(product)"
                     :class="{
                         'cursor-pointer hover:shadow-md hover:border-orange-200 active:scale-[0.99]': product.stock > 0,
                         'opacity-50 cursor-not-allowed bg-gray-50/70': product.stock <= 0
                     }"
                     class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm transition flex flex-col justify-between select-none">

                    <!-- Baris 1: Kode Barang -->
                    <div class="text-[11px] font-mono text-gray-400 tracking-wider" x-text="product.code"></div>

                    <!-- Baris 2: Nama Barang (Maks 2 Baris) -->
                    <h3 class="text-sm font-semibold text-gray-900 mt-1 mb-4 line-clamp-2 leading-snug"
                        x-text="product.name"></h3>

                    <!-- Baris 3: Harga (Kiri) + Info Stok (Kanan) Sejajar -->
                    <div class="flex items-center justify-between pt-2 border-t border-gray-50 text-xs">
                        <!-- Harga Oranye Tebal -->
                        <span class="text-sm font-bold text-orange-600 tabular-nums"
                              x-text="formatRupiah(product.price)"></span>

                        <!-- Status Stok -->
                        <div>
                            <template x-if="product.stock <= 0">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-500">
                                    Habis
                                </span>
                            </template>
                            <template x-if="product.stock > 0 && product.stock < 5">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-600 border border-red-100 tabular-nums">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                    <span x-text="'Stok menipis • ' + product.stock"></span>
                                </span>
                            </template>
                            <template x-if="product.stock >= 5">
                                <span class="text-gray-400 text-xs tabular-nums"
                                      x-text="'Stok ' + product.stock"></span>
                            </template>
                        </div>
                    </div>

                </div>
            </template>
        </div>

        <!-- Empty State Pencarian -->
        <div x-show="filteredProducts.length === 0"
             class="py-16 text-center text-gray-400">
            <p class="text-sm font-semibold text-gray-700">Barang tidak ditemukan</p>
            <p class="text-xs mt-1">Tidak ada produk yang cocok dengan pencarian "<span x-text="searchQuery"></span>".</p>
        </div>

    </section>

    <!-- KOLOM KANAN: Panel Pesanan / Keranjang (~35%, Menempel Penuh Kanan) -->
    <aside class="w-full lg:w-[380px] xl:w-[420px] bg-white border-t lg:border-t-0 lg:border-l border-gray-100 flex flex-col justify-between shrink-0 h-full shadow-sm z-20">

        <!-- Header Panel Pesanan -->
        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h2 class="text-base font-bold text-gray-900">Pesanan</h2>
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-orange-50 text-orange-600 tabular-nums"
                      x-text="cartTotalQuantity() + ' item'"></span>
            </div>
            <button type="button"
                    x-show="cart.length > 0"
                    @click="clearCart()"
                    class="text-xs font-semibold text-gray-400 hover:text-red-600 transition">
                Kosongkan
            </button>
        </div>

        <!-- Daftar Item Keranjang (Scrollable) -->
        <div class="flex-1 overflow-y-auto p-5 divide-y divide-gray-100">
            <template x-for="item in cart" :key="item.product_id">
                <div class="py-3.5 first:pt-0 last:pb-0 flex flex-col gap-2">
                    <!-- Nama & Tombol Hapus -->
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs font-semibold text-gray-800 leading-snug" x-text="item.name"></span>
                        <button type="button"
                                @click="removeFromCart(item.product_id)"
                                class="text-gray-400 hover:text-red-600 transition p-0.5"
                                title="Hapus item">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Subtotal & Stepper Minimalis [- qty +] -->
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-gray-900 tabular-nums"
                              x-text="formatRupiah(item.price * item.quantity)"></span>

                        <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-white shadow-xs">
                            <button type="button"
                                    @click="decreaseQty(item.product_id)"
                                    class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-50 active:bg-gray-100 transition text-sm font-bold">
                                -
                            </button>
                            <span class="w-8 h-8 flex items-center justify-center text-xs font-bold text-gray-800 tabular-nums select-none"
                                  x-text="item.quantity"></span>
                            <button type="button"
                                    @click="increaseQty(item.product_id)"
                                    :disabled="item.quantity >= item.stock"
                                    :class="{'opacity-30 cursor-not-allowed': item.quantity >= item.stock, 'hover:bg-gray-50 active:bg-gray-100': item.quantity < item.stock}"
                                    class="w-8 h-8 flex items-center justify-center text-gray-600 transition text-sm font-bold">
                                +
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Keranjang Kosong State -->
            <div x-show="cart.length === 0"
                 class="h-48 flex flex-col items-center justify-center text-gray-300 text-center">
                <svg class="w-10 h-10 mb-2 stroke-[1.3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <p class="text-xs font-medium text-gray-400">Keranjang masih kosong</p>
                <p class="text-[11px] text-gray-300 mt-0.5">Pilih barang dari katalog di samping</p>
            </div>
        </div>

        <!-- Bagian Bawah: Pembayaran & Nominal Cepat -->
        <div class="p-5 border-t border-gray-100 bg-[#F8F9FA]/40 space-y-4">

            <!-- Error Banner -->
            <div x-show="errorMessage"
                 x-cloak
                 class="p-3 rounded-xl bg-red-50 border border-red-100 text-red-700 text-xs flex items-center justify-between">
                <span x-text="errorMessage"></span>
                <button type="button" @click="errorMessage = ''" class="text-red-400 hover:text-red-700 font-bold ml-2">×</button>
            </div>

            <!-- Baris Total Belanja -->
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-gray-600">Total</span>
                <span class="text-xl font-bold text-orange-600 tabular-nums"
                      x-text="formatRupiah(cartTotalAmount())"></span>
            </div>

            <!-- 5 Tombol Nominal Cepat Sejajar: Pas, 10rb, 20rb, 50rb, 100rb -->
            <div class="grid grid-cols-5 gap-1.5">
                <button type="button"
                        @click="setQuickPayment('exact')"
                        :disabled="cart.length === 0"
                        class="h-9 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-white hover:border-orange-300 active:bg-orange-50 transition flex items-center justify-center disabled:opacity-40 disabled:cursor-not-allowed">
                    Pas
                </button>
                <button type="button"
                        @click="setQuickPayment(10000)"
                        :disabled="cart.length === 0"
                        class="h-9 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-white hover:border-orange-300 active:bg-orange-50 transition flex items-center justify-center disabled:opacity-40 disabled:cursor-not-allowed">
                    10rb
                </button>
                <button type="button"
                        @click="setQuickPayment(20000)"
                        :disabled="cart.length === 0"
                        class="h-9 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-white hover:border-orange-300 active:bg-orange-50 transition flex items-center justify-center disabled:opacity-40 disabled:cursor-not-allowed">
                    20rb
                </button>
                <button type="button"
                        @click="setQuickPayment(50000)"
                        :disabled="cart.length === 0"
                        class="h-9 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-white hover:border-orange-300 active:bg-orange-50 transition flex items-center justify-center disabled:opacity-40 disabled:cursor-not-allowed">
                    50rb
                </button>
                <button type="button"
                        @click="setQuickPayment(100000)"
                        :disabled="cart.length === 0"
                        class="h-9 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-white hover:border-orange-300 active:bg-orange-50 transition flex items-center justify-center disabled:opacity-40 disabled:cursor-not-allowed">
                    100rb
                </button>
            </div>

            <!-- Input Uang Bayar (Rp) -->
            <div>
                <label for="paid_input" class="block text-xs font-medium text-gray-600 mb-1">
                    Uang Bayar (Rp)
                </label>
                <input type="number"
                       id="paid_input"
                       x-model.number="paidAmount"
                       placeholder="0"
                       min="0"
                       step="1000"
                       class="w-full h-11 px-3.5 rounded-xl border border-gray-200 text-sm font-semibold tabular-nums focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 transition bg-white" />
            </div>

            <!-- Tampilan Otomatis Kembalian -->
            <div class="flex items-center justify-between text-xs py-1">
                <span class="text-gray-500">Kembalian</span>
                <span class="font-bold text-sm tabular-nums"
                      :class="cartChangeAmount() >= 0 ? 'text-gray-900' : 'text-red-500'"
                      x-text="cartChangeAmount() >= 0 ? formatRupiah(cartChangeAmount()) : 'Uang bayar kurang'"></span>
            </div>

            <!-- 1 Tombol CTA Oranye: Bayar -->
            <button type="button"
                    @click="processCheckout()"
                    :disabled="isSubmitting || cart.length === 0 || paidAmount < cartTotalAmount()"
                    :class="{
                        'bg-orange-500 hover:bg-orange-600 text-white shadow-sm cursor-pointer': !isSubmitting && cart.length > 0 && paidAmount >= cartTotalAmount(),
                        'bg-gray-200 text-gray-400 cursor-not-allowed': isSubmitting || cart.length === 0 || paidAmount < cartTotalAmount()
                    }"
                    class="w-full min-h-[48px] rounded-xl font-semibold text-sm transition flex items-center justify-center gap-2">
                <template x-if="isSubmitting">
                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </template>
                <span x-text="isSubmitting ? 'Memproses Transaksi...' : 'Bayar'"></span>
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
        // Data katalog awal dari server
        products: {!! json_encode($products->map(fn($p) => [
            'id' => $p->id,
            'code' => $p->code,
            'name' => $p->name,
            'price' => (int) $p->price,
            'stock' => (int) $p->stock,
        ])) !!},

        searchQuery: '',
        cart: [],
        paidAmount: 0,
        isSubmitting: false,
        errorMessage: '',

        // State Modal Struk & Alert
        showReceiptModal: false,
        modalCloseLabel: 'Transaksi Baru',
        receipt: null,
        lowStockAlerts: [],
        showLowStockToast: false,

        init() {
            // Komponen siap
        },

        // Filter produk client-side instan
        get filteredProducts() {
            if (!this.searchQuery || this.searchQuery.trim() === '') {
                return this.products;
            }
            const q = this.searchQuery.toLowerCase().trim();
            return this.products.filter(p =>
                p.name.toLowerCase().includes(q) || p.code.toLowerCase().includes(q)
            );
        },

        // Tambah produk ke keranjang
        addToCart(product) {
            const existing = this.cart.find(item => item.product_id === product.id);
            if (existing) {
                if (existing.quantity < product.stock) {
                    existing.quantity += 1;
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
        },

        // Tambah qty
        increaseQty(productId) {
            const item = this.cart.find(i => i.product_id === productId);
            if (!item) return;

            if (item.quantity < item.stock) {
                item.quantity += 1;
            }
        },

        // Hapus item dari keranjang
        removeFromCart(productId) {
            this.cart = this.cart.filter(i => i.product_id !== productId);
        },

        // Kosongkan keranjang
        clearCart() {
            this.cart = [];
            this.paidAmount = 0;
            this.errorMessage = '';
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
                    // Auto hide toast setelah 8 detik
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
        }
    }
}
</script>
@endpush
