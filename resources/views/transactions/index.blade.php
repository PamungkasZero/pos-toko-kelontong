@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Toko Kelontong Mandiri')

@section('content')
<div x-data="transactionHistory()"
     class="max-w-6xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Riwayat Transaksi</h1>
            <p class="text-sm text-gray-500 mt-0.5">Menampilkan 10 transaksi terakhir</p>
        </div>
        <a href="{{ route('pos.index') }}"
           class="min-h-[44px] px-5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold transition shadow-sm inline-flex items-center justify-center gap-2 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Transaksi Baru</span>
        </a>
    </div>

    <!-- Tabel Riwayat Transaksi (Strict 7 Kolom) -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-[#F8F9FA]/60 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                        <th class="py-3.5 px-6">No. Invoice</th>
                        <th class="py-3.5 px-6">Waktu</th>
                        <th class="py-3.5 px-6">Total Item</th>
                        <th class="py-3.5 px-6">Total Belanja</th>
                        <th class="py-3.5 px-6">Uang Bayar</th>
                        <th class="py-3.5 px-6">Kembalian</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sales as $sale)
                        <tr class="hover:bg-gray-50/70 transition">
                            <!-- Kolom 1: No. Invoice -->
                            <td class="py-4 px-6 font-mono text-xs font-semibold text-gray-700 tabular-nums">
                                {{ $sale->invoice_number }}
                            </td>

                            <!-- Kolom 2: Waktu -->
                            <td class="py-4 px-6 text-xs text-gray-500 whitespace-nowrap">
                                {{ $sale->formattedTime() }}
                            </td>

                            <!-- Kolom 3: Total Item -->
                            <td class="py-4 px-6 text-xs text-gray-700 tabular-nums">
                                {{ $sale->totalQuantity() }} item
                            </td>

                            <!-- Kolom 4: Total Belanja -->
                            <td class="py-4 px-6 font-bold text-orange-600 text-sm tabular-nums">
                                @rupiah($sale->total_amount)
                            </td>

                            <!-- Kolom 5: Uang Bayar -->
                            <td class="py-4 px-6 text-xs text-gray-600 tabular-nums">
                                @rupiah($sale->paid_amount)
                            </td>

                            <!-- Kolom 6: Kembalian -->
                            <td class="py-4 px-6 text-xs font-medium text-gray-900 tabular-nums">
                                @rupiah($sale->change_amount)
                            </td>

                            <!-- Kolom 7: Aksi -->
                            <td class="py-4 px-6 text-right">
                                <button type="button"
                                        @click="viewReceipt({{ $sale->id }})"
                                        class="min-h-[36px] px-3.5 rounded-lg border border-gray-200 hover:border-orange-200 hover:bg-orange-50/50 text-xs font-semibold text-orange-600 transition inline-flex items-center gap-1.5 shadow-2xs">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span>Lihat Struk</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-6 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12 mb-3 stroke-[1.2]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                    </svg>
                                    <p class="text-base font-semibold text-gray-700">Belum ada riwayat transaksi</p>
                                    <p class="text-xs text-gray-400 mt-1 max-w-sm">
                                        Seluruh transaksi kasir yang selesai diproses akan dicatat dan ditampilkan di halaman ini.
                                    </p>
                                    <a href="{{ route('pos.index') }}"
                                       class="mt-4 px-4 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold transition shadow-sm">
                                        Buka Kasir Sekarang
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Struk Transaksi -->
    @include('partials.receipt-modal')

</div>
@endsection

@push('scripts')
<script>
function transactionHistory() {
    return {
        showReceiptModal: false,
        modalCloseLabel: 'Tutup',
        receipt: null,
        isLoadingReceipt: false,

        async viewReceipt(saleId) {
            this.isLoadingReceipt = true;
            try {
                const response = await fetch(`/transactions/${saleId}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data struk transaksi.');
                }

                const data = await response.json();
                this.receipt = data.receipt;
                this.modalCloseLabel = 'Tutup';
                this.showReceiptModal = true;
            } catch (err) {
                alert(err.message || 'Terjadi kesalahan saat memuat struk.');
            } finally {
                this.isLoadingReceipt = false;
            }
        },

        closeReceiptModal() {
            this.showReceiptModal = false;
            this.receipt = null;
        }
    }
}
</script>
@endpush
