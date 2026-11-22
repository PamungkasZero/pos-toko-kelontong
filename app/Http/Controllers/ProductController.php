<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\ExcelReportService;
use App\Services\ProductCatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function __construct(
        protected ProductCatalogService $catalogService
    ) {}

    /**
     * Display a listing of the products with search, status filtering, and sorting.
     */
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $status = $request->query('status'); // 'all', 'low_stock', 'out_of_stock'
        $sort = $request->query('sort', 'name'); // 'name', 'stock_asc', 'code'

        $query = Product::query()->search($search);

        // Filter status stok
        if ($status === 'low_stock') {
            $query->where('stock', '>', 0)->where('stock', '<', 5);
        } elseif ($status === 'out_of_stock') {
            $query->where('stock', '<=', 0);
        }

        // Urutan barang
        if ($sort === 'stock_asc') {
            $query->orderBy('stock', 'asc')->orderBy('name', 'asc');
        } elseif ($sort === 'code') {
            $query->orderBy('code', 'asc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(15)->withQueryString();

        $kpi = [
            'total_sku' => Product::count(),
            'total_stock_units' => (int) Product::sum('stock'),
            'low_stock_count' => Product::lowStock()->count(),
            'inventory_value' => (int) (Product::selectRaw('COALESCE(SUM(price * stock), 0) as total_val')->value('total_val') ?? 0),
        ];

        return view('products.index', [
            'products' => $products,
            'search' => $search,
            'status' => $status ?? 'all',
            'sort' => $sort,
            'kpi' => $kpi,
            'dataSource' => 'Database',
        ]);
    }

    /**
     * Quick Restock endpoint: Tambah stok instan tanpa edit seluruh data barang.
     */
    public function restock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'add_stock' => ['required', 'integer', 'min:1'],
        ], [
            'add_stock.required' => 'Jumlah penambahan stok wajib diisi.',
            'add_stock.integer' => 'Jumlah penambahan stok harus berupa angka bulat positif.',
            'add_stock.min' => 'Jumlah penambahan stok minimal 1 unit.',
        ]);

        $added = (int) $validated['add_stock'];
        $product->increment('stock', $added);

        // Hapus cache katalog agar layar kasir langsung sinkron
        $this->catalogService->invalidateCache();

        return redirect()->route('products.index')
            ->with('success', "Stok barang '{$product->name}' berhasil ditambah {$added} unit (Total stok saat ini: {$product->fresh()->stock} unit).");
    }

    /**
     * Ekspor Laporan Stok Inventaris ke Excel (.xlsx).
     */
    public function export(ExcelReportService $excelService): Response
    {
        return $excelService->exportProducts();
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        return view('products.create', [
            'product' => new Product(),
            'dataSource' => 'Database',
        ]);
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        Product::create($request->validated());

        $this->catalogService->invalidateCache();

        return redirect()
            ->route('products.index')
            ->with('success', 'Barang baru berhasil ditambahkan ke katalog toko.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
            'dataSource' => 'Database',
        ]);
    }

    /**
     * Update the specified product in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        $this->catalogService->invalidateCache();

        return redirect()
            ->route('products.index')
            ->with('success', "Data barang '{$product->name}' berhasil diperbarui.");
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        $this->catalogService->invalidateCache();

        return redirect()
            ->route('products.index')
            ->with('success', "Barang '{$name}' berhasil dihapus dari katalog.");
    }
}
