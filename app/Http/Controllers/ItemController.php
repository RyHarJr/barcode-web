<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Product;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Exports\ItemsExport;
use App\Imports\ItemsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Response;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $locations = Location::orderBy('name', 'asc')->get();
        $query = Item::with(['location', 'product']);

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            })->orWhere('barcode_value', 'like', "%{$search}%");
        }

        $items = $query->latest()->paginate(10)->withQueryString();

        return view('dashboard.items.index', compact('items', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'nullable|string|max:100',
            'product_name' => 'required|string|max:255',
            'location_id' => 'required|exists:locations,id',
            'quantity' => 'nullable|integer|min:1',
            'notes' => 'nullable|string',
        ], [
            'product_name.required' => 'Nama produk wajib diisi.',
            'location_id.required' => 'Lokasi wajib dipilih.',
            'location_id.exists' => 'Lokasi yang dipilih tidak valid.',
            'quantity.min' => 'Kuantitas minimal adalah 1 unit.',
        ]);

        $sku = !empty($validated['sku'])
            ? trim($validated['sku'])
            : 'PRD-' . strtoupper(substr(md5($validated['product_name'] . time()), 0, 6));

        // Find or create the master product
        $product = Product::firstOrCreate(
            ['sku' => $sku],
            ['name' => $validated['product_name']]
        );

        // Check existing count for this product in this location
        $existingCount = Item::where('location_id', $validated['location_id'])
            ->where('product_id', $product->id)
            ->count();

        $entryNumber = $existingCount + 1;

        // Create new item entry
        $barcodeValue = 'BAR-' . strtoupper(substr(uniqid(), -6)) . rand(10, 99);

        $item = Item::create([
            'product_id' => $product->id,
            'location_id' => $validated['location_id'],
            'quantity' => $validated['quantity'] ?? 1,
            'entry_number' => $entryNumber,
            'barcode_value' => $barcodeValue,
            'notes' => $validated['notes'] ?? null,
        ]);

        $item->load(['location', 'product']);
        $locationName = $item->location ? $item->location->name : 'Lokasi Terpilih';

        if ($entryNumber > 1) {
            $msg = "Entry Ke-{$entryNumber} // Barang '{$item->product->name}' (ID: {$item->product->sku}) sebanyak {$item->quantity} unit berhasil dicatat. Ini adalah entry ke-{$entryNumber} dari produk yang diinput sebelumnya di lokasi '{$locationName}'.";

            return redirect()->route('items.index')
                ->with('success_dedup', $msg);
        }

        $msg = "Entry Ke-1 // Barang '{$item->product->name}' (ID: {$item->product->sku}) sebanyak {$item->quantity} unit berhasil dicatat pertama kali di lokasi '{$locationName}'. Barcode ID: {$item->barcode_value}.";

        return redirect()->route('items.index')
            ->with('success', $msg);
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:100',
            'product_name' => 'required|string|max:255',
            'location_id' => 'required|exists:locations,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        // Find or create product
        $product = Product::firstOrCreate(
            ['sku' => $validated['sku']],
            ['name' => $validated['product_name']]
        );

        $item->update([
            'product_id' => $product->id,
            'location_id' => $validated['location_id'],
            'quantity' => $validated['quantity'],
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('items.index')
            ->with('success', "Data barang '{$product->name}' berhasil diperbarui.");
    }

    public function destroy(Item $item)
    {
        $name = $item->product->name;
        $item->delete();

        return redirect()->route('items.index')
            ->with('success', "Barang '{$name}' berhasil dihapus dari inventori.");
    }

    public function printBarcode(Item $item)
    {
        $item->load(['location', 'product']);
        return view('dashboard.items.barcode-print', compact('item'));
    }

    public function export(Request $request)
    {
        return Excel::download(new ItemsExport($request), 'data_inventory_' . date('Ymd_His') . '.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls|max:5120',
        ]);

        try {
            Excel::import(new ItemsImport, $request->file('file'));
            return back()->with('success', 'Data Inventory berhasil diimport.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=template_inventory.csv',
        ];

        $columns = ['ID Produk / SKU', 'Nama Produk', 'Lokasi Gudang', 'Jumlah', 'Catatan'];

        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fputcsv($file, ['SKU-001', 'Monitor Dell 24', 'Rak A1', '10', 'Barang baru']);
            fputcsv($file, ['', 'Keyboard Logitech', 'Rak B2', '5', 'Bisa tanpa SKU, akan auto-generate']);
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
