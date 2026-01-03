<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Expense.php
class Expense extends Model
{
    protected $fillable = [
        'concepto',
        'monto',
        'descripcion',
        'fecha'
    ];
}

