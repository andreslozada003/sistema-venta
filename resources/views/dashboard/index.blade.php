@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/dashboard-advanced.css') }}">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="dash-container">

    <h2 class="dash-title">📊 Dashboard General</h2>

    {{-- TARJETAS DE VENTAS --}}
    <div class="stats-grid">

        <div class="stat-card green">
            <h5>Hoy</h5>
            <p class="count">{{ $ventasHoy }}</p>
            <span>${{ number_format($totalHoy,0,',','.') }}</span>
        </div>

        <div class="stat-card blue">
            <h5>Semana</h5>
            <p class="count">{{ $ventasSemana }}</p>
            <span>${{ number_format($totalSemana,0,',','.') }}</span>
        </div>

        <div class="stat-card orange">
            <h5>Mes</h5>
            <p class="count">{{ $ventasMes }}</p>
            <span>${{ number_format($totalMes,0,',','.') }}</span>
        </div>

        <div class="stat-card purple">
            <h5>Año</h5>
            <p class="count">{{ $ventasAnio }}</p>
            <span>${{ number_format($totalAnio,0,',','.') }}</span>
        </div>

    </div>

    {{-- ALERTAS STOCK BAJO --}}
    <div class="alert-section">
        <h4>🚨 Alertas de Stock Bajo</h4>

        @if($lowStockProducts->isEmpty())
            <p class="ok">✔️ Todo el stock está en buen nivel</p>
        @else
            <ul>
                @foreach($lowStockProducts as $p)
                    <li>
                        <strong>{{ $p->nombre }}</strong>
                        <span>Stock: {{ $p->stock }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- GRAFICAS --}}
    <div class="charts-grid">

        <div class="chart-card">
            <h5>📥 Entradas vs 📤 Salidas</h5>
            <canvas id="movementChart"></canvas>
        </div>

        <div class="chart-card">
            <h5>📦 Kardex por Producto</h5>

            <form method="GET" class="kardex-filter">
                <select name="product_id" onchange="this.form.submit()">
                    <option value="">Seleccione producto</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            {{ request('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->nombre }}
                        </option>
                    @endforeach
                </select>
            </form>

            @if($kardex)
            <table class="kardex-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kardex as $k)
                    <tr class="{{ $k->type }}">
                        <td>{{ $k->created_at->format('d/m/Y') }}</td>
                        <td>{{ ucfirst($k->type) }}</td>
                        <td>{{ $k->cantidad }}</td>
                        <td>{{ $k->descripcion }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p class="muted">Seleccione un producto para ver su Kardex</p>
            @endif
        </div>

    </div>

</div>

<script>
new Chart(document.getElementById('movementChart'), {
    type: 'bar',
    data: {
        labels: ['Entradas', 'Salidas', 'Garantías', 'Reparaciones'],
        datasets: [{
            data: [
                {{ $totales['entrada'] }},
                {{ $totales['salida'] }},
                {{ $totales['garantia'] }},
                {{ $totales['reparacion'] }}
            ],
            backgroundColor: ['#22c55e','#ef4444','#f59e0b','#3b82f6']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});
</script>
@endsection
