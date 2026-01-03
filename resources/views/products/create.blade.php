@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endpush

@section('content')
<div class="product-wrapper">

    <div class="product-card">
        <div class="product-header">
            <h3>📦 Registrar Producto</h3>
            <p>Gestión de inventario</p>
        </div>

        <form method="POST" action="{{ route('products.store') }}" class="product-form">
            @csrf

            <div class="form-group">
                <label>Código *</label>
                <input type="text" name="codigo" placeholder="PRD001" required>
            </div>

            <div class="form-group">
                <label>Nombre del Producto *</label>
                <input type="text" name="nombre" placeholder="Cargador Tipo C" required>
            </div>

            <div class="form-group">
                <label>Precio de Compra *</label>
                <input type="number" step="0.01" name="precio_compra" placeholder="0.00" required>
            </div>

            <div class="form-group">
                <label>Precio de Venta *</label>
                <input type="number" step="0.01" name="precio_venta" placeholder="0.00" required>
            </div>

            <div class="form-group">
                <label>Stock *</label>
                <input type="number" name="stock" placeholder="0" required>
            </div>

            <div class="form-group">
                <label>Unidad</label>
                <select name="unidad">
                    <option value="unidad">Unidad</option>
                    <option value="caja">Caja</option>
                </select>
            </div>

            <div class="form-actions">
                <button class="btn-save">Guardar Producto</button>
            </div>
        </form>
    </div>

</div>
@endsection
