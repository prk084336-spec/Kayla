<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Products;

class Orders extends Model
{
    protected $fillable = [
        'product_id',
        'jumlah',
        'total_harga',
        'bayar',
        'kembalian'
    ];

    public function product()
    {
        return $this->belongsTo(Products::class)
                    ->withDefault();
    }
}