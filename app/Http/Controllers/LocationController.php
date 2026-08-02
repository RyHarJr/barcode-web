<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use App\Exports\LocationsExport;
use Maatwebsite\Excel\Facades\Excel;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::withCount('items');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $locations = $query->orderBy('name', 'asc')->paginate(10)->withQueryString();

        return view('dashboard.locations.index', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:locations,name',
        ], [
            'name.required' => 'Nama lokasi wajib diisi.',
            'name.unique' => 'Nama lokasi sudah terdaftar di sistem.',
        ]);

        $location = Location::create($validated);

        return redirect()->route('locations.index')
            ->with('success', "Lokasi '{$location->name}' berhasil dicatat ke Master Data.");
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:locations,name,' . $location->id,
        ], [
            'name.required' => 'Nama lokasi wajib diisi.',
            'name.unique' => 'Nama lokasi sudah terdaftar di sistem.',
        ]);

        $location->update($validated);

        return redirect()->route('locations.index')
            ->with('success', "Lokasi berhasil diperbarui menjadi '{$location->name}'.");
    }

    public function destroy(Location $location)
    {
        $name = $location->name;
        $location->delete();

        return redirect()->route('locations.index')
            ->with('success', "Lokasi '{$name}' telah dihapus dari sistem.");
    }

    public function export()
    {
        return Excel::download(new LocationsExport, 'data_lokasi_' . date('Ymd_His') . '.xlsx');
    }
}
