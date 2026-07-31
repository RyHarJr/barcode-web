<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'product_id',
        'product_name',
        'location_id',
        'quantity',
        'entry_number',
        'barcode_value',
        'notes',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
