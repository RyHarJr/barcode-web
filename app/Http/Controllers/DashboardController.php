<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Location;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $totalSku = Item::distinct('product_id')->count('product_id');
        $totalQuantity = Item::sum('quantity');
        $totalLocations = Location::count();
        $recentItems = Item::with('location')->orderBy('created_at', 'desc')->take(8)->get();
        $locationStats = Location::withCount('items')->orderBy('items_count', 'desc')->take(6)->get();

        return view('dashboard.index', compact(
            'totalItems',
            'totalSku',
            'totalQuantity',
            'totalLocations',
            'recentItems',
            'locationStats'
        ));
    }
}
