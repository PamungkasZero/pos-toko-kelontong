<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Services\ProductCatalogService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PosController extends Controller
{
    public function __construct(
        protected ProductCatalogService $catalogService
    ) {}

    /**
     * Display the POS cashier screen.
     */
    public function index(): View
    {
        $catalog = $this->catalogService->getCatalog();

        return view('pos.index', [
            'products' => $catalog['products'],
            'dataSource' => $catalog['source'],
        ]);
    }

    /**
     * Handle atomic checkout process.
     */
    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'paid_amount' => ['required', 'integer', 'min:0'],
        ], [
            'items.required' => 'Keranjang pesanan tidak boleh kosong.',
            'items.min' => 'Keranjang pesanan minimal memiliki 1 barang.',
            'items.*.product_id.required' => 'ID barang wajib ada.',
            'items.*.quantity.required' => 'Jumlah barang wajib diisi.',
            'items.*.quantity.min' => 'Jumlah barang minimal 1.',
            'paid_amount.required' => 'Uang bayar wajib diisi.',
            'paid_amount.integer' => 'Uang bayar harus berupa angka bulat.',
            'paid_amount.min' => 'Uang bayar tidak boleh kurang dari 0.',
        ]);

        $itemInputs = collect($validated['items']);
        $paidAmount = (int) $validated['paid_amount'];

        // Group quantities if same product_id appears multiple times
        $groupedQuantities = [];
        foreach ($itemInputs as $item) {
            $pId = (int) $item['product_id'];
            $qty = (int) $item['quantity'];
            $groupedQuantities[$pId] = ($groupedQuantities[$pId] ?? 0) + $qty;
        }

        $productIds = array_keys($groupedQuantities);

        DB::beginTransaction();

        try {
            // Lock products for update to avoid race conditions
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $calculatedTotal = 0;
            $itemsToInsert = [];
            $updatedStocks = [];
            $lowStockAlerts = [];

            foreach ($groupedQuantities as $productId => $qty) {
                /** @var Product|null $product */
                $product = $products->get($productId);

                if (! $product) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "Barang dengan ID {$productId} tidak ditemukan di sistem."
                    ], 422);
                }

                if ($product->stock < $qty) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "Stok barang '{$product->name}' tidak mencukupi (tersedia: {$product->stock}, diminta: {$qty})."
                    ], 422);
                }

                $subtotal = $product->price * $qty;
                $calculatedTotal += $subtotal;

                $itemsToInsert[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];

                // Deduct stock
                $newStock = $product->stock - $qty;
                $product->stock = $newStock;
                $product->save();

                $updatedStocks[$product->id] = $newStock;

                if ($newStock < 5) {
                    $lowStockAlerts[] = [
                        'id' => $product->id,
                        'code' => $product->code,
                        'name' => $product->name,
                        'stock' => $newStock,
                    ];
                }
            }

            // Verify payment amount against recalculated official total
            if ($paidAmount < $calculatedTotal) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Uang bayar tidak mencukupi. Total belanja: ' . rupiah($calculatedTotal) . ', uang bayar: ' . rupiah($paidAmount) . '.'
                ], 422);
            }

            $changeAmount = $paidAmount - $calculatedTotal;

            // Generate daily sequential invoice number: INV-YYYYMMDD-0001
            $today = Carbon::now('Asia/Jakarta')->format('Ymd');
            $prefix = "INV-{$today}-";

            $latestSale = Sale::query()
                ->where('invoice_number', 'like', "{$prefix}%")
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

            if ($latestSale) {
                $lastSequence = (int) substr($latestSale->invoice_number, -4);
                $nextSequence = str_pad((string) ($lastSequence + 1), 4, '0', STR_PAD_LEFT);
            } else {
                $nextSequence = '0001';
            }

            $invoiceNumber = $prefix . $nextSequence;

            // Create Sale record
            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'total_amount' => $calculatedTotal,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
            ]);

            // Create SaleItem records
            foreach ($itemsToInsert as $itemData) {
                $sale->items()->create($itemData);
            }

            DB::commit();

            // Invalidate Redis catalog cache right after successful commit
            $this->catalogService->invalidateCache();

            $sale->load('items');

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses.',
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
                'updated_stocks' => $updatedStocks,
                'low_stock_alerts' => $lowStockAlerts,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Terjadi kesalahan sistem saat memproses transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}
