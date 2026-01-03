@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/garantia-index.css') }}">

<div class="garantia-container">

    <div class="garantia-card">

        <h3 class="title">🛡️ Garantías por Producto</h3>

        <!-- FILTRO -->
        <form method="GET" class="filter-form">
            <input
                type="text"
                name="producto"
                placeholder="Buscar producto..."
                value="{{ request('producto') }}"
            >
            <button class="btn-primary">Filtrar</button>
        </form>

        <!-- TABLA -->
        <div class="table-wrapper">
            <table class="garantia-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad en Garantía</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($garantias as $g)
                        <tr>
                            <td>{{ $g->nombre }}</td>
                            <td class="cantidad">
                                {{ $g->total_garantias }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="empty">
                                No hay garantías registradas
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
