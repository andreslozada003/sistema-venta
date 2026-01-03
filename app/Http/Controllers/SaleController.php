<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\Client;



class SaleController extends Controller
{
        public function index(Request $request)
    {
        $query = Sale::with(['client', 'details.product']);

        if ($request->filled('fecha')) {
            $query->whereDate('created_at', $request->fecha);
        }

        if ($request->filled('product_id')) {
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('product_id', $request->product_id);
            });
        }

        return view('sales.index', [
            'sales' => $query->latest()->get(),
            'products' => Product::all(),
            'fecha' => $request->fecha,
            'product_id' => $request->product_id
        ]);
    }
    public function create()
    {
        return view('sales.create', [
            'clients' => Client::all(),
            'products' => Product::all()
        ]);
    }

    public function store(Request $request)
    {
        try {

            DB::beginTransaction();

            $sale = Sale::create([
                'client_id' => $request->client_id,
                'total' => 0,
                'ganancia' => 0
            ]);

            $total = 0;
            $gananciaTotal = 0;

            foreach ($request->products as $item) {

                if (empty($item['id']) || empty($item['cantidad'])) {
                    continue;
                }

                $product = Product::findOrFail($item['id']);
                $cantidad = (int) $item['cantidad'];

                // 🚨 VALIDACIÓN DE STOCK
                if ($product->stock < $cantidad) {

                    DB::rollBack();

                    return redirect()
                        ->back()
                        ->withInput()
                        ->with(
                            'error',
                            "❌ No hay stock suficiente del producto '{$product->nombre}'. 
                            Disponible: {$product->stock}"
                        );
                }

                $subtotal = $product->precio_venta * $cantidad;
                $ganancia = ($product->precio_venta - $product->precio_compra) * $cantidad;

                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'cantidad' => $cantidad,
                    'precio_compra' => $product->precio_compra,
                    'precio_venta' => $product->precio_venta,
                    'ganancia' => $ganancia
                ]);

                // 📉 descontar stock
                $product->decrement('stock', $cantidad);

                $total += $subtotal;
                $gananciaTotal += $ganancia;
            }

            $sale->update([
                'total' => $total,
                'ganancia' => $gananciaTotal
            ]);

            DB::commit();

            return redirect()
                ->route('dashboard')
                ->with('success', '✅ Venta registrada correctamente');

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', '⚠️ Ocurrió un error al registrar la venta');
        }
    }



}

