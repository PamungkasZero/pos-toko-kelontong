<!-- Modal Struk Transaksi (Siap Cetak Thermal 80mm / Kertas Standar) -->
<div x-show="showReceiptModal"
     x-cloak
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-[2px] flex items-center justify-center p-4"
     @keydown.escape.window="closeReceiptModal()">

    <!-- Card Modal -->
    <div x-show="showReceiptModal"
         x-transition:enter="transition ease-out duration-220"
         x-transition:enter-start="translate-y-4 opacity-0 scale-[0.98]"
         x-transition:enter-end="translate-y-0 opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="translate-y-0 opacity-100 scale-100"
         x-transition:leave-end="translate-y-4 opacity-0 scale-[0.98]"
         class="bg-white rounded-lg shadow-2xl max-w-sm w-full overflow-hidden border border-slate-200 flex flex-col"
         @click.outside="closeReceiptModal()">

        <!-- Area Struk (Dicetak saat Cetak Struk ditekan, presisi 80mm thermal) -->
        <div id="printable-receipt" class="p-5 text-slate-900 bg-white">
            <!-- Header Struk -->
            <div class="text-center pb-3 border-b border-dashed border-slate-300">
                <!-- Checkmark Pop Icon (Hanya Tampil di Layar, Disembunyikan saat Cetak) -->
                <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 mx-auto mb-2 flex items-center justify-center animate-checkmark-pop no-print">
                    <svg class="w-5 h-5 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h2 class="text-sm font-black tracking-tight text-slate-900 uppercase">Toko Kelontong Mandiri</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Terminal POS PaaS Mandiri Dokploy</p>
                <div class="mt-2.5 text-xs text-slate-700 font-mono flex flex-col gap-0.5">
                    <div class="flex justify-between">
                        <span class="text-slate-400">No. Invoice:</span>
                        <span class="font-bold text-slate-900" x-text="receipt?.invoice_number"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Waktu:</span>
                        <span class="font-medium text-slate-800" x-text="receipt?.created_at_formatted"></span>
                    </div>
                </div>
            </div>

            <!-- Daftar Item Belanja -->
            <div class="py-3 border-b border-dashed border-slate-300 space-y-2.5 font-mono">
                <template x-for="(item, idx) in (receipt?.items || [])" :key="idx">
                    <div class="text-xs">
                        <div class="font-bold text-slate-900 font-sans" x-text="item.product_name"></div>
                        <div class="flex justify-between text-slate-500 mt-0.5 tabular-nums">
                            <span>
                                <span x-text="item.quantity"></span> &times; <span x-text="item.unit_price_formatted"></span>
                            </span>
                            <span class="font-bold text-slate-900" x-text="item.subtotal_formatted"></span>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Ringkasan Pembayaran -->
            <div class="py-3 border-b border-dashed border-slate-300 space-y-1.5 text-xs tabular-nums">
                <div class="flex justify-between text-sm font-black text-slate-900">
                    <span>Total Belanja:</span>
                    <span class="text-[#0052A5] font-black text-base" x-text="receipt?.total_amount_formatted"></span>
                </div>
                <div class="flex justify-between text-slate-600 font-medium">
                    <span>Uang Bayar:</span>
                    <span class="font-bold text-slate-800" x-text="receipt?.paid_amount_formatted"></span>
                </div>
                <div class="flex justify-between text-slate-600 font-medium">
                    <span>Kembalian:</span>
                    <span class="font-black text-emerald-700 text-sm" x-text="receipt?.change_amount_formatted"></span>
                </div>
            </div>

            <!-- Footer Struk -->
            <div class="pt-3 text-center">
                <p class="text-xs font-bold text-slate-700">Terima kasih atas kunjungan Anda!</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Barang yang sudah dibeli tidak dapat ditukar</p>
            </div>
        </div>

        <!-- Tombol Aksi Modal (Disembunyikan saat dicetak) -->
        <div class="bg-slate-50 px-4 py-3 border-t border-slate-200 flex items-center justify-end gap-2 no-print">
            <button type="button"
                    @click="window.print()"
                    class="h-9 px-3.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-all duration-100 active:scale-95 flex items-center gap-1.5 shadow-2xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Struk</span>
            </button>
            <button type="button"
                    @click="closeReceiptModal()"
                    class="h-9 px-4 rounded-md bg-[#0052A5] hover:bg-[#003d7a] text-white text-xs font-bold transition-all duration-100 active:scale-95 shadow-xs flex items-center justify-center">
                <span x-text="modalCloseLabel || 'Tutup'"></span>
            </button>
        </div>

    </div>
</div>
