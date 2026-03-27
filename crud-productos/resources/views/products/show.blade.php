<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h1>{{ $product->name }}</h1>
    <p><strong>Descripción:</strong> {{ $product->description ?? 'Sin descripción' }}</p>
    <p><strong>Precio:</strong> ${{ number_format($product->price, 2) }}</p>
    <p><strong>Stock:</strong> {{ $product->stock }}</p>

    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Editar</a>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Volver</a>
</body>
</html>
