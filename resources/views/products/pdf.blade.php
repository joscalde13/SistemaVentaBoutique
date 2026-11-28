<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #18181b; }
    h1 { font-size: 18px; margin: 0; }
    .muted { color: #71717a; }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; }
    th { background: #18181b; color: #fff; text-align: left; padding: 6px; font-size: 8px; }
    td { padding: 6px; border-bottom: 1px solid #e4e4e7; }
</style>
</head>
<body>
    <h1>Inventario de prendas</h1>
    <p class="muted">Generado el {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr><th>Prenda</th><th>Categoría</th><th>Talla</th><th>Color</th><th>Compra</th><th>Venta</th><th>Existencias</th><th>Estado</th></tr>
        </thead>
        <tbody>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name }}</td>
                <td>{{ $product->size ?: '—' }}</td>
                <td>{{ $product->color ?: '—' }}</td>
                <td>{{ $currencySymbol }} {{ number_format((float) $product->purchase_price, 2) }}</td>
                <td>{{ $currencySymbol }} {{ number_format((float) $product->sale_price, 2) }}</td>
                <td>{{ $product->stock }}</td>
                <td>{{ $product->status }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="muted">No se encontraron prendas.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
