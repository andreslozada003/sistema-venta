<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Repair;
use Illuminate\Http\Request;

class RepairController extends Controller
{
    public function index()
    {
        return view('repairs.index', [
            'repairs' => Repair::with('client')->latest()->get(),
            'clients' => Client::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required',
            'telefono' => 'required',
            'tipo' => 'required',
            'motivo' => 'required',
            'estado_ingreso' => 'required',
            'fecha_ingreso' => 'required'
        ]);

        Repair::create($request->all());

        return redirect()->back()->with('success', 'Reparación registrada');
    }
}

