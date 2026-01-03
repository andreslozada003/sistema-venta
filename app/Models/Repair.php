<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Repair extends Model
{
    protected $fillable = [
        'client_id',
        'telefono',
        'tipo',
        'motivo',
        'estado_ingreso',
        'precio',
        'garantia_meses',
        'fecha_ingreso',
        'fecha_salida',
        'estado'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}

