<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Inventario</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS propio -->    
    <link rel="stylesheet" href="{{ asset('css/layout-admin.css') }}">
    @stack('styles')

</head>
<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">CELU STAR</div>

        <nav class="menu">
            <a class="menu-item" href="{{ route('dashboard') }}"> Dashboard</a>
            <a class="menu-item" href="{{ route('products.create') }}"> Nuevo Producto</a>
            <a class="menu-item" href="{{ route('movements.index') }}"> Movimientos</a>
            <a class="menu-item" href="{{ route('products.index') }}"> Inventario</a>
            <a class="menu-item" href="{{ route('clients.create') }}"> Nuevo Cliente</a>
            <a class="menu-item" href="{{ route('clients.index') }}"> Clientes</a>
            <a class="menu-item" href="{{ route('sales.create') }}"> Nueva Venta</a>
            <a class="menu-item" href="{{ route('repairs.index') }}"> Sistema de Reparacion</a>
            <a class="menu-item" href="{{ route('sales.index') }}"> Ver Detallado Ventas</a>
            <a class="menu-item" href="{{ route('garantias.index') }}"> Ver Total Garantia</a>
            <a class="menu-item" href="{{ route('expenses.index') }}"> Gastos</a>


 
        </nav>
    </aside>

    <!-- CONTENIDO -->
    <main class="content">
        @yield('content')
    </main>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
