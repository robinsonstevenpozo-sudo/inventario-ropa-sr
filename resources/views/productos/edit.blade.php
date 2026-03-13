<h1>Editar Producto</h1>

<form action="/productos/{{ $producto->id }}" method="POST">

@csrf
@method('PUT')

Nombre
<input type="text" name="nombre" value="{{ $producto->nombre }}">

Tipo
<input type="text" name="tipo" value="{{ $producto->tipo }}">

Talla
<input type="text" name="talla" value="{{ $producto->talla }}">

Precio
<input type="number" name="precio" value="{{ $producto->precio }}">

Stock
<input type="number" name="stock" value="{{ $producto->stock }}">

<button type="submit">Actualizar</button>

</form>