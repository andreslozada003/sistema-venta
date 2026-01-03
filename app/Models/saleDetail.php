<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'cantidad',
        'precio_compra',
        'precio_venta',
        'ganancia'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

