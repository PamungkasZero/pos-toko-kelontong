<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Shuchkin\SimpleXLSXGen;
use Symfony\Component\HttpFoundation\Response;

class ExcelReportService
{
    /**
     * Generate Sales Excel (.xlsx) report using lightweight SimpleXLSXGen.
     * Supports optional date filters ?from=YYYY-MM-DD&to=YYYY-MM-DD.
     */
    public function exportSales(?string $from = null, ?string $to = null): Response
    {
        $query = Sale::with('items')->latest('created_at');

        if (!empty($from)) {
            $startDate = Carbon::parse($from, 'Asia/Jakarta')->startOfDay();
            $query->where('created_at', '>=', $startDate);
        }

        if (!empty($to)) {
            $endDate = Carbon::parse($to, 'Asia/Jakarta')->endOfDay();
            $query->where('created_at', '<=', $endDate);
        }

        $sales = $query->get();

        $rows = [];
        // Header Dokumen
        $rows[] = ['<style font-size="14"><b>LAPORAN PENJUALAN - TOKO KELONTONG MANDIRI</b></style>'];
        $periodText = (!empty($from) && !empty($to))
            ? "Periode: {$from} s/d {$to}"
            : (!empty($from) ? "Periode: Mulai {$from}" : (!empty($to) ? "Periode: Sampai {$to}" : "Periode: Seluruh Riwayat Transaksi"));
        $rows[] = [$periodText];
        $rows[] = ['Waktu Ekspor: ' . Carbon::now('Asia/Jakarta')->translatedFormat('d F Y H:i:s') . ' WIB'];
        $rows[] = []; // Baris pemisah kosong

        // Header Kolom Tabel
        $rows[] = [
            '<b>No. Invoice</b>',
            '<b>Tanggal & Waktu</b>',
            '<b>Daftar Barang (Qty)</b>',
            '<b>Total Item</b>',
            '<b>Total Belanja (Rp)</b>',
            '<b>Uang Bayar (Rp)</b>',
            '<b>Kembalian (Rp)</b>',
        ];

        $totalTransactions = 0;
        $totalItemsAll = 0;
        $totalOmzetAll = 0;
        $totalPaidAll = 0;
        $totalChangeAll = 0;

        foreach ($sales as $sale) {
            $itemDescriptions = $sale->items->map(function ($item) {
                return $item->product_name . ' (' . $item->quantity . ')';
            })->implode(', ');

            $itemCount = (int) $sale->totalQuantity();
            $totalAmount = (int) $sale->total_amount;
            $paidAmount = (int) $sale->paid_amount;
            $changeAmount = (int) $sale->change_amount;

            $rows[] = [
                $sale->invoice_number,
                $sale->formattedTime(),
                $itemDescriptions,
                $itemCount,
                $totalAmount,
                $paidAmount,
                $changeAmount,
            ];

            $totalTransactions++;
            $totalItemsAll += $itemCount;
            $totalOmzetAll += $totalAmount;
            $totalPaidAll += $paidAmount;
            $totalChangeAll += $changeAmount;
        }

        // Baris Ringkasan: GRAND TOTAL
        $rows[] = [];
        $rows[] = [
            '<b>GRAND TOTAL</b>',
            "<b>{$totalTransactions} Transaksi</b>",
            '',
            "<b>{$totalItemsAll}</b>",
            "<b>{$totalOmzetAll}</b>",
            "<b>{$totalPaidAll}</b>",
            "<b>{$totalChangeAll}</b>",
        ];

        $filename = 'Laporan-Penjualan-Toko-Kelontong-' . Carbon::now('Asia/Jakarta')->format('Ymd') . '.xlsx';
        $xlsx = SimpleXLSXGen::fromArray($rows);

        return response((string) $xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0, no-cache, no-store',
        ]);
    }

    /**
     * Generate Stock Inventory Excel (.xlsx) report using lightweight SimpleXLSXGen.
     */
    public function exportProducts(): Response
    {
        $products = Product::query()->orderBy('name')->get();

        $rows = [];
        $rows[] = ['<style font-size="14"><b>LAPORAN STOK INVENTARIS - TOKO KELONTONG MANDIRI</b></style>'];
        $rows[] = ['Waktu Ekspor: ' . Carbon::now('Asia/Jakarta')->translatedFormat('d F Y H:i:s') . ' WIB'];
        $rows[] = []; // Baris pemisah kosong

        // Header Kolom Tabel
        $rows[] = [
            '<b>Kode SKU</b>',
            '<b>Nama Barang</b>',
            '<b>Harga Satuan (Rp)</b>',
            '<b>Stok</b>',
            '<b>Status Stok</b>',
            '<b>Nilai Aset (Rp)</b>',
        ];

        $totalUnits = 0;
        $totalAssetValue = 0;

        foreach ($products as $p) {
            $stock = (int) $p->stock;
            $price = (int) $p->price;
            $assetValue = $stock * $price;

            $status = 'Aman';
            if ($stock <= 0) {
                $status = 'Habis';
            } elseif ($stock < 5) {
                $status = 'Stok Menipis';
            }

            $rows[] = [
                $p->code,
                $p->name,
                $price,
                $stock,
                $status,
                $assetValue,
            ];

            $totalUnits += $stock;
            $totalAssetValue += $assetValue;
        }

        // Baris Ringkasan: TOTAL INVENTARIS
        $rows[] = [];
        $rows[] = [
            '<b>TOTAL INVENTARIS</b>',
            "<b>" . count($products) . " SKU</b>",
            '',
            "<b>{$totalUnits} Unit</b>",
            '',
            "<b>{$totalAssetValue}</b>",
        ];

        $filename = 'Laporan-Stok-Toko-Kelontong-' . Carbon::now('Asia/Jakarta')->format('Ymd') . '.xlsx';
        $xlsx = SimpleXLSXGen::fromArray($rows);

        return response((string) $xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0, no-cache, no-store',
        ]);
    }
}
