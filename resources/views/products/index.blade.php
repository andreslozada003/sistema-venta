@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/prodc-index.css') }}">

<div class="products-container">

    <h3 class="title">📦 Listado de Productos</h3>

    {{-- FILTRO POR CÓDIGO --}}
    <div class="card filter-card">
        <form method="GET" class="filter-form">
            <input
                type="text"
                name="codigo"
                value="{{ $codigo }}"
                placeholder="Código del producto (ej: C310)">

            <button class="btn-primary">Buscar</button>

            <input
                type="text"
                value="{{ $productoEncontrado ? $productoEncontrado->nombre : '' }}"
                placeholder="Nombre del producto"
                readonly>
        </form>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABLA --}}
    <div class="table-card">
        <table class="products-table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Compra</th>
                    <th>Venta</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                <tr>
                    <td class="code">{{ $p->codigo }}</td>
                    <td>{{ $p->nombre }}</td>
                    <td class="money">${{ number_format($p->precio_compra, 0, ',', '.') }}</td>
                    <td class="money">${{ number_format($p->precio_venta, 0, ',', '.') }}</td>
                    <td class="stock">{{ $p->stock }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty">
                        No se encontró el producto
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
