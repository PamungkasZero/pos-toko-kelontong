<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Display a listing of the 10 most recent transactions.
     */
    public function index(): View
    {
        $sales = Sale::with('items')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('transactions.index', [
            'sales' => $sales,
            'dataSource' => 'Database',
        ]);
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
