<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Exports\ProductsExport;
use App\Imports\ProductsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Response;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%");
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        return view('dashboard.products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:255|unique:products',
            'name' => 'required|string|max:255',
        ]);

        Product::create($validated);

        return back()->with('success', 'Master Barang berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:255',
        ]);

        $product->update($validated);

        return back()->with('success', 'Master Barang berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        // Check if product is used in inventory
        if ($product->items()->count() > 0) {
            return back()->with('error', 'Gagal menghapus! Master Barang ini masih memiliki data Inventory yang terkait.');
        }

        $product->delete();

        return back()->with('success', 'Master Barang berhasil dihapus.');
    }

    public function search(Request $request)
    {
        $sku = $request->query('sku');
        if (!$sku) {
            return response()->json(['success' => false]);
        }

        $product = Product::where('sku', $sku)->first();
        if ($product) {
            return response()->json([
                'success' => true,
                'data' => [
                    'name' => $product->name
                ]
            ]);
        }

        return response()->json(['success' => false]);
    }

    public function export(Request $request)
    {
        return Excel::download(new ProductsExport($request), 'master_barang_' . date('Ymd_His') . '.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls|max:5120',
        ]);

        try {
            Excel::import(new ProductsImport, $request->file('file'));
            return back()->with('success', 'Data Master Barang berhasil diimport.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=template_master_barang.csv',
        ];

        $columns = ['ID Produk / SKU', 'Nama Produk'];

        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fputcsv($file, ['SKU-001', 'Contoh Barang A']);
            fputcsv($file, ['SKU-002', 'Contoh Barang B']);
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
