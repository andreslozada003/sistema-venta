<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductMovement;
use Illuminate\Http\Request;

class ProductMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductMovement::with('product');

        if ($request->type) {
            $query->where('type', $request->type);
        }

        return view('movements.index', [
            'movements' => $query->latest()->get(),
            'products' => Product::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'type' => 'required',
            'cantidad' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        // 🔥 LÓGICA DE STOCK
        switch ($request->type) {
            case 'entrada':
            case 'reparacion':
                $product->stock += $request->cantidad;
                break;

            case 'salida':
            case 'garantia':
                $product->stock -= $request->cantidad;
                break;
        }

        $product->save();

        ProductMovement::create($request->all());

        return redirect()->back()->with('success', 'Movimiento registrado');
    }
}

