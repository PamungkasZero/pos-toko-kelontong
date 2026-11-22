@extends('layouts.app')

@section('title', 'Riwayat & Laporan Transaksi - Toko Kelontong Mandiri')

@section('content')
<div x-data="transactionHistory()"
     class="w-full max-w-7xl mx-auto px-6 py-5 space-y-5">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-black text-slate-900 tracking-tight">Riwayat & Laporan Penjualan</h1>
            <p class="text-xs text-slate-500 mt-0.5">Analisis performa penjualan, 5 produk terlaris, dan ekspor pembukuan toko.</p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto shrink-0">
            <!-- Tombol Ekspor Excel (.xlsx) dengan Filter Tanggal Aktif -->
            <a href="{{ route('transactions.export', array_filter(['from' => $from, 'to' => $to])) }}"
               class="h-9 px-3.5 rounded-md bg-[#1D6F42] hover:bg-[#155734] text-white text-xs font-bold transition-all duration-100 active:scale-95 shadow-xs flex items-center gap-1.5"
               title="Unduh laporan transaksi ke format Excel (.xlsx)">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Ekspor Excel (.xlsx)</span>
            </a>

            <!-- Tombol Transaksi Baru Alfamart Blue (#0052A5) -->
            <a href="{{ route('pos.index') }}"
               class="h-9 px-3.5 rounded-md bg-[#0052A5] hover:bg-[#003d7a] text-white text-xs font-bold transition-all duration-100 active:scale-95 shadow-xs flex items-center gap-1.5">
                <svg class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Transaksi Baru</span>
            </a>
        </div>
    </div>

    <!-- 4 Kartu KPI Analitik Pemilik Toko (Data Nyata Database) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
        <!-- KPI 1: Omzet Hari Ini -->
        <div class="bg-white rounded-lg border border-slate-200 p-3.5 shadow-2xs hover:border-slate-300 hover:shadow-sm transition-all duration-150">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Omzet Hari Ini</span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-2xl font-black text-[#0052A5] tabular-nums">@rupiah($kpi['omzet_today'] ?? 0)</span>
                <span class="text-xs text-slate-500 font-medium">WIB</span>
            </div>
        </div>

        <!-- KPI 2: Transaksi Hari Ini -->
        <div class="bg-white rounded-lg border border-slate-200 p-3.5 shadow-2xs hover:border-slate-300 hover:shadow-sm transition-all duration-150">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Transaksi Hari Ini</span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-2xl font-black text-slate-900 tabular-nums">{{ $kpi['transactions_today'] ?? 0 }}</span>
                <span class="text-xs text-slate-500 font-medium">Struk</span>
            </div>
        </div>

        <!-- KPI 3: Rata-Rata Struk (Average Basket Size) -->
        <div class="bg-white rounded-lg border border-slate-200 p-3.5 shadow-2xs hover:border-slate-300 hover:shadow-sm transition-all duration-150">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Rata-Rata Struk (Basket)</span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-xl font-black text-slate-900 tabular-nums">@rupiah($kpi['average_basket'] ?? 0)</span>
                <span class="text-xs text-slate-500 font-medium">/ Transaksi</span>
            </div>
        </div>

        <!-- KPI 4: Total Omzet Keseluruhan -->
        <div class="bg-white rounded-lg border border-slate-200 p-3.5 shadow-2xs hover:border-slate-300 hover:shadow-sm transition-all duration-150">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Omzet Keseluruhan</span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-xl font-black text-emerald-700 tabular-nums">@rupiah($kpi['omzet_total'] ?? 0)</span>
                <span class="text-xs text-slate-500 font-medium">Kumulatif</span>
            </div>
        </div>
    </div>

    <!-- Panel 5 Produk Terlaris (Top 5 Best-Selling Products) -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <span class="bg-[#FFCC00] text-slate-950 text-[10px] font-extrabold uppercase px-2 py-0.5 rounded tracking-wider">
                    TERLARIS
                </span>
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">5 Produk Paling Laku (Top Sales)</h3>
            </div>
            <span class="text-[11px] text-slate-400 font-medium">Berdasarkan total unit terjual</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
            @forelse($topProducts as $idx => $tp)
                <div class="bg-slate-50 border border-slate-200 rounded p-2.5 flex flex-col justify-between hover:border-slate-300 hover:shadow-sm transition-all duration-150">
                    <div>
                        <div class="flex items-center justify-between text-[11px] font-bold text-slate-400 mb-1">
                            <span>#{{ $idx + 1 }}</span>
                            <span class="bg-blue-50 text-[#0052A5] px-1.5 py-0.2 rounded font-extrabold tabular-nums">
                                {{ $tp->total_qty }} pcs
                            </span>
                        </div>
                        <h4 class="text-xs font-bold text-slate-900 leading-snug line-clamp-2" title="{{ $tp->product_name }}">
                            {{ $tp->product_name }}
                        </h4>
                    </div>
                    <div class="mt-2 pt-1.5 border-t border-slate-200/80 text-[11px] font-extrabold text-emerald-700 tabular-nums">
                        @rupiah($tp->total_revenue)
                    </div>
                </div>
            @empty
                <div class="col-span-full py-4 text-center text-xs text-slate-400">
                    Belum ada data barang terjual untuk dihitung.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Toolbar Filter Rentang Tanggal -->
    <div class="bg-white rounded-lg border border-slate-200 p-3 shadow-2xs">
        <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-col sm:flex-row items-center gap-2.5">
            <span class="text-xs font-bold text-slate-700 uppercase tracking-wider self-start sm:self-center shrink-0">
                Filter Tanggal:
            </span>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <input type="date"
                       name="from"
                       value="{{ $from }}"
                       class="h-9 px-2.5 rounded-md border border-slate-300 text-xs font-semibold text-slate-800 bg-white focus:outline-none focus:border-[#0052A5]"
                       title="Dari Tanggal" />
                <span class="text-xs text-slate-400 font-bold">s/d</span>
                <input type="date"
                       name="to"
                       value="{{ $to }}"
                       class="h-9 px-2.5 rounded-md border border-slate-300 text-xs font-semibold text-slate-800 bg-white focus:outline-none focus:border-[#0052A5]"
                       title="Sampai Tanggal" />
            </div>

            <button type="submit"
                    class="h-9 px-4 rounded-md bg-[#0052A5] hover:bg-[#003d7a] text-white text-xs font-bold transition-all duration-100 active:scale-95 flex items-center justify-center shrink-0 w-full sm:w-auto">
                Terapkan Filter
            </button>

            @if($isFiltered)
                <a href="{{ route('transactions.index') }}"
                   class="h-9 px-3 rounded-md border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition-all duration-100 active:scale-95 flex items-center justify-center shrink-0"
                   title="Reset rentang tanggal">
                    Reset
                </a>
                <span class="text-xs text-slate-500 font-medium">
                    (Menampilkan hasil filter tanggal)
                </span>
            @else
                <span class="text-xs text-slate-400 font-medium">
                    (Default: 10 Transaksi Terakhir)
                </span>
            @endif
        </form>
    </div>

    <!-- Tabel Riwayat Transaksi (Strict Retail Standard) -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                        <th class="py-3 px-4">No. Invoice</th>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Total Item</th>
                        <th class="py-3 px-4">Total Belanja</th>
                        <th class="py-3 px-4">Uang Bayar</th>
                        <th class="py-3 px-4">Kembalian</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sales as $sale)
                        <tr class="hover:bg-blue-50/40 transition-colors duration-100">
                            <!-- Kolom 1: No. Invoice -->
                            <td class="py-3 px-4 font-mono font-bold text-slate-900 tabular-nums">
                                {{ $sale->invoice_number }}
                            </td>

                            <!-- Kolom 2: Waktu -->
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap font-medium">
                                {{ $sale->formattedTime() }}
                            </td>

                            <!-- Kolom 3: Total Item -->
                            <td class="py-3 px-4 font-bold text-slate-700 tabular-nums">
                                {{ $sale->totalQuantity() }} item
                            </td>

                            <!-- Kolom 4: Total Belanja -->
                            <td class="py-3 px-4 font-black text-[#0052A5] text-sm tabular-nums">
                                @rupiah($sale->total_amount)
                            </td>

                            <!-- Kolom 5: Uang Bayar -->
                            <td class="py-3 px-4 font-semibold text-slate-700 tabular-nums">
                                @rupiah($sale->paid_amount)
                            </td>

                            <!-- Kolom 6: Kembalian -->
                            <td class="py-3 px-4 font-black text-emerald-700 tabular-nums">
                                @rupiah($sale->change_amount)
                            </td>

                            <!-- Kolom 7: Aksi -->
                            <td class="py-3 px-4 text-right">
                                <button type="button"
                                        @click="viewReceipt({{ $sale->id }})"
                                        class="h-7 px-2.5 rounded border border-slate-300 bg-white hover:border-[#0052A5] hover:text-[#0052A5] font-bold text-[11px] text-slate-700 transition-all duration-100 active:scale-95 inline-flex items-center gap-1 shadow-2xs">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span>Lihat Struk</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400">
                                    <p class="text-sm font-bold text-slate-700">Belum ada riwayat transaksi</p>
                                    <p class="text-xs text-slate-400 mt-1 max-w-sm">
                                        {{ $isFiltered ? 'Tidak ada transaksi yang cocok pada rentang tanggal tersebut.' : 'Seluruh transaksi kasir yang selesai diproses akan dicatat di sini.' }}
                                    </p>
                                    @if($isFiltered)
                                        <a href="{{ route('transactions.index') }}" class="mt-3 px-3 py-1.5 rounded-md border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition-all duration-100 active:scale-95">
                                            Reset Filter Tanggal
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination (Hanya jika terfilter rentang tanggal) -->
        @if(method_exists($sales, 'hasPages') && $sales->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50 flex items-center justify-between text-xs text-slate-500">
                <div>
                    Menampilkan <span class="font-bold text-slate-800">{{ $sales->firstItem() }}</span> - <span class="font-bold text-slate-800">{{ $sales->lastItem() }}</span> dari <span class="font-bold text-slate-800">{{ $sales->total() }}</span> transaksi
                </div>
                <div class="flex items-center gap-1">
                    @if ($sales->onFirstPage())
                        <span class="px-2.5 py-1 rounded border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed font-medium text-xs">Sebelumnya</span>
                    @else
                        <a href="{{ $sales->previousPageUrl() }}" class="px-2.5 py-1 rounded border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 transition-all duration-100 active:scale-95 font-semibold text-xs">Sebelumnya</a>
                    @endif

                    @if ($sales->hasMorePages())
                        <a href="{{ $sales->nextPageUrl() }}" class="px-2.5 py-1 rounded border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 transition-all duration-100 active:scale-95 font-semibold text-xs">Selanjutnya</a>
                    @else
                        <span class="px-2.5 py-1 rounded border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed font-medium text-xs">Selanjutnya</span>
                    @endif
                </div>
            </div>
        @endif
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
