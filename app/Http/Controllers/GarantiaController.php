<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GarantiaController extends Controller
{
    public function index(Request $request)
    {
        $producto = $request->producto;

        $garantias = DB::table('product_movements')
            ->join('products', 'products.id', '=', 'product_movements.product_id')
            ->select(
                'products.nombre',
                DB::raw('SUM(product_movements.cantidad) as total_garantias')
            )
            ->where('product_movements.type', 'garantia')
            ->when($request->producto, function ($q) use ($request) {
                $q->where('products.nombre', 'like', '%' . $request->producto . '%');
            })
            ->groupBy('products.nombre')
            ->orderByDesc('total_garantias')
            ->get();


        return view('garantias.index', compact('garantias', 'producto'));
    }
}
