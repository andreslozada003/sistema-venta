@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/detalle-vent-index.css') }}">

<div class="sales-detail-container">

    <div class="sales-card">

        <h3 class="title">📊 Detalle de Ventas</h3>

        <!-- FILTROS -->
        <form method="GET" id="filters" class="filters">
            <input type="date" name="fecha" value="{{ $fecha }}">

            <select name="product_id">
                <option value="">🧾 Todos los productos</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ $product_id == $product->id ? 'selected' : '' }}>
                        {{ $product->nombre }}
                    </option>
                @endforeach
            </select>
        </form>

        <hr>

        @php
            $totalVentas = 0;
            $totalGanancia = 0;
        @endphp

        <!-- LISTADO DE VENTAS -->
        @forelse($sales as $sale)
            @php
                $totalVentas += $sale->total;
                $totalGanancia += $sale->ganancia;
            @endphp

            <div class="sale-box">
                <div class="sale-header">
                    <span class="sale-id">Venta #{{ $sale->id }}</span>
                    <span class="sale-date">{{ $sale->created_at->format('d/m/Y') }}</span>
                </div>

                <p class="client">
                    👤 <strong>Cliente:</strong> {{ $sale->client->nombre }}
                </p>

                <div class="table-wrapper">
                    <table class="detail-table">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cant</th>
                                <th>Precio</th>
                                <th>Subtotal</th>
                                <th>Ganancia</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->details as $detail)
                            <tr>
                                <td>{{ $detail->product->nombre }}</td>
                                <td>{{ $detail->cantidad }}</td>
                                <td>${{ number_format($detail->precio_venta, 0, ',', '.') }}</td>
                                <td>
                                    ${{ number_format(
                                        $detail->precio_venta * $detail->cantidad,
                                        0, ',', '.'
                                    ) }}
                                </td>
                                <td class="gain">
                                    ${{ number_format($detail->ganancia,0,',','.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="sale-footer">
                    <span>
                        Total:
                        <strong>${{ number_format($sale->total,0,',','.') }}</strong>
                    </span>
                    <span>
                        Ganancia:
                        <strong class="gain">${{ number_format($sale->ganancia,0,',','.') }}</strong>
                    </span>
                </div>
            </div>

        @empty
            <p class="empty">No hay ventas para los filtros seleccionados.</p>
        @endforelse

        <hr>

        <!-- RESUMEN -->
        <div class="summary">
            <h4>📈 Resumen General</h4>
            <p>Total vendido:
                <strong>${{ number_format($totalVentas,0,',','.') }}</strong>
            </p>
            <p>Total ganancia:
                <strong class="gain">${{ number_format($totalGanancia,0,',','.') }}</strong>
            </p>
        </div>

    </div>
</div>

<script>
document.querySelectorAll('#filters input, #filters select')
.forEach(el => {
    el.addEventListener('change', () => {
        document.getElementById('filters').submit();
    });
});
</script>

@endsection
