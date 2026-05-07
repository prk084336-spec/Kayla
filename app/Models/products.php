<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;

class Products extends Model
{
    protected $fillable = [
        'nama_produk',
        'harga',
        'stok'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}