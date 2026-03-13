<h1>Agregar Producto</h1>

<form action="/productos" method="POST">

@csrf

Nombre
<input type="text" name="nombre">

Tipo
<input type="text" name="tipo">

Talla
<input type="text" name="talla">

Precio
<input type="number" name="precio">

Stock
<input type="number" name="stock">

<button type="submit">Guardar</button>

</form>