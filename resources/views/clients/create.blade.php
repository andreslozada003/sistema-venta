@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/clien-create.css') }}">

<div class="client-container">

    <div class="client-card">
        <h3 class="title">👤 Registrar Cliente</h3>

        <form method="POST" action="{{ route('clients.store') }}" class="client-form">
            @csrf

            <div class="form-group">
                <label>Nombre *</label>
                <input type="text" name="nombre" placeholder="Nombre completo" required>
            </div>

            <div class="form-group">
                <label>Teléfono</label>
                <input type="text" name="telefono" placeholder="Ej: 3001234567">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="correo@email.com">
            </div>

            <div class="form-group">
                <label>Dirección</label>
                <textarea name="direccion" rows="3" placeholder="Dirección del cliente"></textarea>
            </div>

            <div class="actions">
                <button class="btn-save">Guardar Cliente</button>
            </div>
        </form>
    </div>

</div>
@endsection
