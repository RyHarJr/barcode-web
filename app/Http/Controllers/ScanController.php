<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index()
    {
        return view('scan');
    }

    public function search(Request $request)
    {
        $barcode = $request->query('barcode');
        
        $item = null;
        if ($barcode) {
            $item = Item::with('location')->where('barcode_value', $barcode)->first();
        }

        return view('scan', compact('item', 'barcode'));
    }
}
