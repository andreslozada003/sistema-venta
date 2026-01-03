<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expenses = Expense::when($request->fecha, function ($q) use ($request) {
                $q->whereDate('fecha', $request->fecha);
            })
            ->orderBy('fecha', 'desc')
            ->get();

        $total = $expenses->sum('monto');

        return view('expenses.index', compact('expenses', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'concepto' => 'required',
            'monto' => 'required|numeric|min:0',
            'fecha' => 'required|date',
        ]);

        Expense::create($request->all());

        return redirect()->back()->with('success', 'Gasto registrado');
    }
}

