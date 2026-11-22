<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Services\ExcelReportService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions, owner KPIs, and top 5 best-selling products.
     */
    public function index(Request $request): View
    {
        $from = $request->query('from');
        $to = $request->query('to');

        $query = Sale::with('items')->latest('created_at');

        if (!empty($from)) {
            $startDate = Carbon::parse($from, 'Asia/Jakarta')->startOfDay();
            $query->where('created_at', '>=', $startDate);
        }

        if (!empty($to)) {
            $endDate = Carbon::parse($to, 'Asia/Jakarta')->endOfDay();
            $query->where('created_at', '<=', $endDate);
        }

        $isFiltered = !empty($from) || !empty($to);

        // Jika tidak ada filter tanggal, default tampilkan 10 transaksi terakhir sesuai spesifikasi
        if (!$isFiltered) {
            $sales = $query->limit(10)->get();
        } else {
            $sales = $query->paginate(20)->withQueryString();
        }

        // 4 KPI Nyata Pemilik Toko (Zona Waktu Asia/Jakarta)
        $today = Carbon::today('Asia/Jakarta');
        $omzetToday = (int) Sale::whereDate('created_at', $today)->sum('total_amount');
        $transactionsToday = (int) Sale::whereDate('created_at', $today)->count();
        $averageBasket = $transactionsToday > 0
            ? (int) round($omzetToday / $transactionsToday)
            : (int) round(Sale::avg('total_amount') ?? 0);
        $omzetTotal = (int) Sale::sum('total_amount');

        $kpi = [
            'omzet_today' => $omzetToday,
            'transactions_today' => $transactionsToday,
            'average_basket' => $averageBasket,
            'omzet_total' => $omzetTotal,
        ];

        // 5 Produk Terlaris (Query Agregasi sale_items)
        $topProducts = DB::table('sale_items')
            ->select(
                'product_name',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(subtotal) as total_revenue')
            )
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('transactions.index', [
            'sales' => $sales,
            'kpi' => $kpi,
            'topProducts' => $topProducts,
            'from' => $from,
            'to' => $to,
            'isFiltered' => $isFiltered,
            'dataSource' => 'Database',
        ]);
    }

    /**
     * Ekspor Laporan Penjualan ke Excel (.xlsx) asli dengan query filter tanggal.
     */
    public function export(Request $request, ExcelReportService $excelService): Response
    {
        return $excelService->exportSales(
            $request->query('from'),
            $request->query('to')
        );
    }

    /**
     * Display the specified transaction receipt data as JSON.
     */
    public function show(Sale $sale): JsonResponse
    {
        $sale->load('items');

        return response()->json([
            'success' => true,
            'receipt' => [
                'id' => $sale->id,
                'invoice_number' => $sale->invoice_number,
                'created_at_formatted' => $sale->formattedTime(),
                'total_amount' => $sale->total_amount,
                'total_amount_formatted' => rupiah($sale->total_amount),
                'paid_amount' => $sale->paid_amount,
                'paid_amount_formatted' => rupiah($sale->paid_amount),
                'change_amount' => $sale->change_amount,
                'change_amount_formatted' => rupiah($sale->change_amount),
                'total_quantity' => $sale->totalQuantity(),
                'items' => $sale->items->map(fn ($item) => [
                    'product_name' => $item->product_name,
                    'unit_price' => $item->unit_price,
                    'unit_price_formatted' => rupiah($item->unit_price),
                    'quantity' => $item->quantity,
                    'subtotal' => $item->subtotal,
                    'subtotal_formatted' => rupiah($item->subtotal),
                ]),
            ],
        ]);
    }
}
