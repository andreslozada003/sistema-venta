<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
        public function index(Request $request)
    {
        $codigo = $request->codigo;

        $products = \App\Models\Product::when($codigo, function ($q) use ($codigo) {
                $q->where('codigo', $codigo);
            })
            ->get();

        // Producto encontrado (para mostrar el nombre)
        $productoEncontrado = null;
        if ($codigo) {
            $productoEncontrado = \App\Models\Product::where('codigo', $codigo)->first();
        }

        return view('products.index', compact('products', 'productoEncontrado', 'codigo'));
    }


    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|unique:products',
            'nombre' => 'required',
            'precio_compra' => 'required|numeric',
            'precio_venta' => 'required|numeric',
            'stock' => 'required|integer',
            'unidad' => 'required'
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Producto registrado correctamente');
    }
}

