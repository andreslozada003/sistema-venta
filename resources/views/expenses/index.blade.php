@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/gasto-index.css') }}">

<div class="expense-container">

    <div class="expense-card">

        <h3 class="title">💸 Gastos Varios</h3>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- FORMULARIO REGISTRO -->
        <form method="POST" action="{{ route('expenses.store') }}" class="expense-form">
            @csrf

            <input type="text" name="concepto" placeholder="Concepto (Ej: Energía, Gasolina)" required>

            <input type="number" name="monto" placeholder="Monto" required>

            <input type="text" name="descripcion" placeholder="Descripción (opcional)">

            <input type="date" name="fecha" value="{{ date('Y-m-d') }}" required>

            <button class="btn-danger">Guardar Gasto</button>
        </form>

        <hr>

        <!-- FILTRO -->
        <form method="GET" class="filter-form">
            <input type="date" name="fecha" value="{{ request('fecha') }}">
            <button class="btn-primary">Filtrar</button>
        </form>

        <!-- TABLA -->
        <div class="table-wrapper">
            <table class="expense-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Concepto</th>
                        <th>Descripción</th>
                        <th>Monto</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $e)
                    <tr>
                        <td>{{ $e->fecha }}</td>
                        <td>{{ $e->concepto }}</td>
                        <td>{{ $e->descripcion }}</td>
                        <td class="amount">
                            ${{ number_format($e->monto, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="empty">
                            No hay gastos registrados
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- TOTAL -->
        <div class="total-box">
            Total Gastos:
            <span>
                ${{ number_format($total, 0, ',', '.') }}
            </span>
        </div>

    </div>
</div>
@endsection
