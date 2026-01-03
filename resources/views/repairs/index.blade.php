@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/repar-index.css') }}">

<div class="repair-container">

    <div class="repair-card">

        <h3 class="title">🔧 Reparación de Celulares</h3>

        <!-- FORMULARIO -->
        <form method="POST" action="{{ route('repairs.store') }}" class="repair-form">
            @csrf

            <div class="grid">

                <select name="client_id" required>
                    <option value="">👤 Cliente</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">
                            {{ $client->nombre }} - {{ $client->telefono }}
                        </option>
                    @endforeach
                </select>

                <input type="text" name="telefono" placeholder="📱 Modelo del celular" required>

                <select name="tipo" id="tipo" required>
                    <option value="">🛠 Tipo</option>
                    <option value="reparacion">Reparación</option>
                    <option value="revision">Revisión</option>
                </select>

                <input type="number" name="precio" id="precio" placeholder="💰 Precio reparación">

                <select name="garantia_meses">
                    <option value="0">Sin garantía</option>
                    <option value="3">3 meses</option>
                    <option value="6">6 meses</option>
                </select>

                <div>
                    <label>📅 Fecha Ingreso</label>
                    <input type="datetime-local" name="fecha_ingreso"
                        value="{{ now()->format('Y-m-d\TH:i') }}">
                </div>

                <div>
                    <label>📤 Fecha Salida</label>
                    <input type="datetime-local" name="fecha_salida">
                </div>

            </div>

            <textarea name="motivo" placeholder="📝 Motivo de la reparación" required></textarea>

            <textarea name="estado_ingreso" placeholder="📋 Estado del celular al ingresar" required></textarea>

            <button class="btn-primary">
                💾 Guardar Reparación
            </button>

        </form>

        <hr>

        <!-- HISTORIAL -->
        <h4 class="subtitle">📋 Historial de Reparaciones</h4>

        <div class="table-wrapper">
            <table class="repair-table">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Celular</th>
                        <th>Tipo</th>
                        <th>Precio</th>
                        <th>Garantía</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($repairs as $r)
                    <tr>
                        <td>{{ $r->client->nombre }}</td>
                        <td>{{ $r->telefono }}</td>
                        <td>
                            <span class="badge {{ $r->tipo }}">
                                {{ ucfirst($r->tipo) }}
                            </span>
                        </td>
                        <td>${{ number_format($r->precio,0,',','.') }}</td>
                        <td>{{ $r->garantia_meses }} meses</td>
                        <td>{{ $r->estado }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
document.getElementById('tipo').addEventListener('change', function () {
    const precio = document.getElementById('precio');

    if (this.value === 'revision') {
        precio.value = 10000;
        precio.min = 10000;
        precio.max = 100000;
    } else {
        precio.value = '';
        precio.removeAttribute('min');
        precio.removeAttribute('max');
    }
});
</script>

@endsection
