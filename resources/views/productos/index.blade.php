<!DOCTYPE html>
<html>
<head>
<title>Inventario de Ropa SR</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center">Inventario de Ropa SR</h1>

<a href="/productos/create" class="btn btn-primary mb-3">
Agregar Producto
</a>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>Nombre</th>
<th>Tipo</th>
<th>Talla</th>
<th>Precio</th>
<th>Stock</th>
<th>Acciones</th>
</tr>
</thead>

<tbody>

@foreach ($productos as $producto)

<tr>
<td>{{ $producto->nombre }}</td>
<td>{{ $producto->tipo }}</td>
<td>{{ $producto->talla }}</td>
<td>{{ $producto->precio }}</td>
<td>{{ $producto->stock }}</td>

<td>

<a href="/productos/{{ $producto->id }}/edit" class="btn btn-warning btn-sm">
Editar
</a>

<form action="/productos/{{ $producto->id }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
Eliminar
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</body>
</html>