<!-- Modal Struk Transaksi (Siap Cetak Thermal / Kertas) -->
<div x-show="showReceiptModal"
     x-cloak
     class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4"
     @keydown.escape.window="closeReceiptModal()">

    <!-- Card Modal -->
    <div class="bg-white rounded-3xl shadow-2xl max-w-sm w-full overflow-hidden border border-gray-100 flex flex-col"
         @click.outside="closeReceiptModal()">

        <!-- Area Struk (Dicetak saat Cetak Struk ditekan) -->
        <div id="printable-receipt" class="p-6 text-gray-900 bg-white">
            <!-- Header Struk -->
            <div class="text-center pb-4 border-b border-dashed border-gray-200">
                <h2 class="text-base font-bold tracking-tight text-gray-900 uppercase">Toko Kelontong Mandiri</h2>
                <p class="text-xs text-gray-500 mt-0.5">Solusi POS PaaS Mandiri</p>
                <div class="mt-3 text-xs text-gray-600 font-mono flex flex-col gap-1">
                    <div class="flex justify-between">
                        <span class="text-gray-400">No. Invoice:</span>
                        <span class="font-semibold text-gray-800" x-text="receipt?.invoice_number"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Waktu:</span>
                        <span x-text="receipt?.created_at_formatted"></span>
                    </div>
                </div>
            </div>

            <!-- Daftar Item Belanja -->
            <div class="py-4 border-b border-dashed border-gray-200 space-y-3">
                <template x-for="(item, idx) in (receipt?.items || [])" :key="idx">
                    <div class="text-xs">
                        <div class="font-medium text-gray-800" x-text="item.product_name"></div>
                        <div class="flex justify-between text-gray-500 mt-0.5 tabular-nums">
                            <span>
                                <span x-text="item.quantity"></span> × <span x-text="item.unit_price_formatted"></span>
                            </span>
                            <span class="font-semibold text-gray-800" x-text="item.subtotal_formatted"></span>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Ringkasan Pembayaran -->
            <div class="py-4 border-b border-dashed border-gray-200 space-y-1.5 text-xs tabular-nums">
                <div class="flex justify-between text-sm font-bold text-gray-900">
                    <span>Total Belanja:</span>
                    <span class="text-orange-600" x-text="receipt?.total_amount_formatted"></span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Uang Bayar:</span>
                    <span class="font-medium text-gray-800" x-text="receipt?.paid_amount_formatted"></span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Kembalian:</span>
                    <span class="font-semibold text-gray-900" x-text="receipt?.change_amount_formatted"></span>
                </div>
            </div>

            <!-- Footer Struk -->
            <div class="pt-4 text-center">
                <p class="text-xs font-medium text-gray-600">Terima kasih atas kunjungan Anda!</p>
                <p class="text-[10px] text-gray-400 mt-0.5">Barang yang sudah dibeli tidak dapat ditukar</p>
            </div>
        </div>

        <!-- Tombol Aksi Modal (Disembunyikan saat dicetak) -->
        <div class="bg-gray-50/80 px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-2.5 no-print">
            <button type="button"
                    @click="window.print()"
                    class="min-h-[44px] px-4 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-xs font-semibold transition flex items-center gap-1.5 shadow-sm">
                <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Struk</span>
            </button>
            <button type="button"
                    @click="closeReceiptModal()"
                    class="min-h-[44px] px-5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold transition shadow-sm flex items-center justify-center">
                <span x-text="modalCloseLabel || 'Transaksi Baru'"></span>
            </button>
        </div>

    </div>
</div>
