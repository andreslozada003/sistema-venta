@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/venta-create.css') }}">

<div class="sale-container">

    {{-- 🚨 ALERTA DE ERROR (STOCK) --}}
    @if(session('error'))
        <div class="alert alert-danger mb-3">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    <div class="sale-card">
        <h3 class="title">🧾 Nueva Venta</h3>

        <form method="POST" action="{{ route('sales.store') }}">
            @csrf

            <!-- CLIENTE -->
            <div class="form-group">
                <label>Cliente</label>
                <select name="client_id" required>
                    <option value="">Seleccione un cliente</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}"
                            {{ old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- TABLA DE PRODUCTOS -->
            <div class="table-wrapper">
                <table class="sale-table" id="saleTable">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="products[0][id]" class="product-select">
                                    <option value="">Seleccione</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}"
                                            data-price="{{ $product->precio_venta }}">
                                            {{ $product->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>

                            <input type="hidden" name="products[0][price]" class="price">
                            <td class="price-text">$0</td>

                            <td>
                                <input type="number"
                                       name="products[0][cantidad]"
                                       class="qty"
                                       min="1"
                                       value="1">
                            </td>

                            <input type="hidden" class="subtotal">
                            <td class="subtotal-text">$0</td>

                            <td>
                                <button type="button" class="btn-remove">✖</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- ACCIONES -->
            <div class="actions">
                <button type="button" id="addRow" class="btn-secondary">
                    ➕ Agregar producto
                </button>

                <div class="total-box">
                    Total: <span id="total">$0</span>
                </div>
            </div>

            <button class="btn-primary submit-btn">
                💾 Guardar Venta
            </button>

        </form>
    </div>

</div>

<script>
let row = 1;

function formatoCOP(valor) {
    return '$' + Number(valor).toLocaleString('es-CO', {
        minimumFractionDigits: 0
    });
}

// Agregar fila
document.getElementById('addRow').addEventListener('click', () => {
    const tbody = document.querySelector('#saleTable tbody');
    tbody.insertAdjacentHTML('beforeend', `
        <tr>
            <td>
                <select name="products[${row}][id]" class="product-select">
                    <option value="">Seleccione</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            data-price="{{ $product->precio_venta }}">
                            {{ $product->nombre }}
                        </option>
                    @endforeach
                </select>
            </td>

            <input type="hidden" name="products[${row}][price]" class="price">
            <td class="price-text">$0</td>

            <td>
                <input type="number"
                       name="products[${row}][cantidad]"
                       class="qty"
                       min="1"
                       value="1">
            </td>

            <input type="hidden" class="subtotal">
            <td class="subtotal-text">$0</td>

            <td>
                <button type="button" class="btn-remove">✖</button>
            </td>
        </tr>
    `);
    row++;
});

// Seleccionar producto
document.addEventListener('change', e => {
    if (e.target.classList.contains('product-select')) {
        const tr = e.target.closest('tr');
        const price = e.target.selectedOptions[0]?.dataset.price || 0;

        tr.querySelector('.price').value = price;
        tr.querySelector('.price-text').innerText = formatoCOP(price);

        calculateRow(tr);
    }
});

// Cambiar cantidad
document.addEventListener('input', e => {
    if (e.target.classList.contains('qty')) {
        calculateRow(e.target.closest('tr'));
    }
});

// Eliminar fila
document.addEventListener('click', e => {
    if (e.target.classList.contains('btn-remove')) {
        e.target.closest('tr').remove();
        calculateTotal();
    }
});

function calculateRow(tr) {
    const price = Number(tr.querySelector('.price').value || 0);
    const qty = Number(tr.querySelector('.qty').value || 0);
    const subtotal = price * qty;

    tr.querySelector('.subtotal').value = subtotal;
    tr.querySelector('.subtotal-text').innerText = formatoCOP(subtotal);

    calculateTotal();
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal').forEach(el => {
        total += Number(el.value || 0);
    });
    document.getElementById('total').innerText = formatoCOP(total);
}
</script>
@endsection
