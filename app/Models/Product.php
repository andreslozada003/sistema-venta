<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'codigo',
        'nombre',
        'precio_compra',
        'precio_venta',
        'stock',
        'unidad'
    ];
}
