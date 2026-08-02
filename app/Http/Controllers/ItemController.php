<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Exports\ItemsExport;
use Maatwebsite\Excel\Facades\Excel;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $locations = Location::orderBy('name', 'asc')->get();
        $query = Item::with('location');

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                  ->orWhere('product_id', 'like', "%{$search}%")
                  ->orWhere('barcode_value', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('dashboard.items.index', compact('items', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'nullable|string|max:100',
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

        $productId = !empty($validated['product_id'])
            ? trim($validated['product_id'])
            : 'PRD-' . strtoupper(substr(md5($validated['product_name'] . time()), 0, 6));

        // Check how many existing times this product name or id has been entered in this location
        $existingCount = Item::where('location_id', $validated['location_id'])
            ->where(function ($query) use ($validated, $productId) {
                $query->where('product_name', $validated['product_name'])
                      ->orWhere('product_id', $productId);
                if (!empty($validated['product_id'])) {
                    $query->orWhere('product_id', $validated['product_id']);
                }
            })
            ->count();

        $entryNumber = $existingCount + 1;

        // Create new item entry
        $barcodeValue = 'BAR-' . strtoupper(substr(uniqid(), -6)) . rand(10, 99);

        $item = Item::create([
            'product_id' => $productId,
            'product_name' => $validated['product_name'],
            'location_id' => $validated['location_id'],
            'quantity' => $validated['quantity'] ?? 1,
            'entry_number' => $entryNumber,
            'barcode_value' => $barcodeValue,
            'notes' => $validated['notes'] ?? null,
        ]);

        $item->load('location');
        $locationName = $item->location ? $item->location->name : 'Lokasi Terpilih';

        if ($entryNumber > 1) {
            $msg = "PRODUK KE-{$entryNumber} // Barang '{$item->product_name}' (ID: {$item->product_id}) sebanyak {$item->quantity} unit berhasil dicatat. Ini adalah produk ke-{$entryNumber} dari produk yang diinput sebelumnya di lokasi '{$locationName}'.";

            return redirect()->route('items.index')
                ->with('success_dedup', $msg);
        }

        $msg = "PRODUK KE-1 // Barang '{$item->product_name}' (ID: {$item->product_id}) sebanyak {$item->quantity} unit berhasil dicatat pertama kali di lokasi '{$locationName}'. Barcode ID: {$item->barcode_value}.";

        return redirect()->route('items.index')
            ->with('success', $msg);
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'product_id' => 'required|string|max:100',
            'product_name' => 'required|string|max:255',
            'location_id' => 'required|exists:locations,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $item->update($validated);

        return redirect()->route('items.index')
            ->with('success', "Data barang '{$item->product_name}' berhasil diperbarui.");
    }

    public function destroy(Item $item)
    {
        $name = $item->product_name;
        $item->delete();

        return redirect()->route('items.index')
            ->with('success', "Barang '{$name}' berhasil dihapus dari inventori.");
    }

    public function printBarcode(Item $item)
    {
        $item->load('location');
        return view('dashboard.items.barcode-print', compact('item'));
    }

    public function export(Request $request)
    {
        return Excel::download(new ItemsExport($request), 'data_barang_' . date('Ymd_His') . '.xlsx');
    }
}
