@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/movements.css') }}">
@endpush

@section('content')

<div class="movements-container">

    <h3 class="title">📦 Movimientos de Productos</h3>

    <!-- FORMULARIO REGISTRO -->
    <div class="card movement-card">
        <form method="POST" action="{{ route('movements.store') }}" class="movement-form">
            @csrf

            <select name="product_id" required>
                <option value="">🔍 Producto</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->nombre }}</option>
                @endforeach
            </select>

            <select name="type" required>
                <option value="">⚙️ Tipo</option>
                <option value="entrada">Entrada</option>
                <option value="salida">Salida</option>
                <option value="garantia">Garantía</option>
                <option value="reparacion">Reparación</option>
            </select>

            <input type="number" name="cantidad" min="1" placeholder="Cantidad" required>
            <input type="text" name="descripcion" placeholder="Observación">

            <button class="btn-primary">Registrar Movimiento</button>
        </form>
    </div>

    <!-- FILTRO -->
    <div class="filter-box">
        <form method="GET">
            <select name="type" onchange="this.form.submit()">
                <option value="">📂 Todos</option>
                <option value="entrada" {{ request('type')=='entrada'?'selected':'' }}>Entradas</option>
                <option value="salida" {{ request('type')=='salida'?'selected':'' }}>Salidas</option>
                <option value="garantia" {{ request('type')=='garantia'?'selected':'' }}>Garantías</option>
                <option value="reparacion" {{ request('type')=='reparacion'?'selected':'' }}>Reparaciones</option>
            </select>
        </form>
    </div>

    <!-- TABLA -->
    <div class="table-card">
        <table class="table movements-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $m)
                <tr class="row-{{ $m->type }}">
                    <td>{{ $m->product->nombre }}</td>
                    <td>{{ ucfirst($m->type) }}</td>
                    <td>{{ $m->cantidad }}</td>
                    <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No hay movimientos</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
