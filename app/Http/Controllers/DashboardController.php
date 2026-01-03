<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\ProductMovement;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
        public function index(Request $request)
    {
        /* ===== FECHAS ===== */
        $today = Carbon::today();
        $week = Carbon::now()->subDays(7);
        $month = Carbon::now()->startOfMonth();
        $year = Carbon::now()->startOfYear();

        /* ===== VENTAS Y TOTALES ===== */
        $ventasHoy = Sale::whereDate('created_at', $today)->count();
        $totalHoy  = Sale::whereDate('created_at', $today)->sum('total');

        $ventasSemana = Sale::where('created_at', '>=', $week)->count();
        $totalSemana  = Sale::where('created_at', '>=', $week)->sum('total');

        $ventasMes = Sale::where('created_at', '>=', $month)->count();
        $totalMes  = Sale::where('created_at', '>=', $month)->sum('total');

        $ventasAnio = Sale::where('created_at', '>=', $year)->count();
        $totalAnio  = Sale::where('created_at', '>=', $year)->sum('total');

        /* ===== MOVIMIENTOS ===== */
        $totales = [
            'entrada' => ProductMovement::where('type', 'entrada')->sum('cantidad'),
            'salida' => ProductMovement::where('type', 'salida')->sum('cantidad'),
            'garantia' => ProductMovement::where('type', 'garantia')->sum('cantidad'),
            'reparacion' => ProductMovement::where('type', 'reparacion')->sum('cantidad'),
        ];

        /* ===== STOCK BAJO ===== */
        $lowStockProducts = Product::where('stock', '<=', 5)->get();

        /* ===== KARDEX ===== */
        $kardex = null;
        if ($request->product_id) {
            $kardex = ProductMovement::where('product_id', $request->product_id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('dashboard.index', [
            'ventasHoy' => $ventasHoy,
            'totalHoy' => $totalHoy,
            'ventasSemana' => $ventasSemana,
            'totalSemana' => $totalSemana,
            'ventasMes' => $ventasMes,
            'totalMes' => $totalMes,
            'ventasAnio' => $ventasAnio,
            'totalAnio' => $totalAnio,
            'totales' => $totales,
            'lowStockProducts' => $lowStockProducts,
            'kardex' => $kardex,
            'products' => Product::all(),
        ]);
    }

}
