<!DOCTYPE html>
<html>
<head>
    <title>Crear Producto</title>
</head>
<body>

<h1>Crear Producto</h1>

<form action="{{ route('products.store') }}" method="POST">
    @csrf

    <label>Nombre:</label><br>
    <input type="text" name="name"><br><br>

    <label>Precio:</label><br>
    <input type="number" name="price" step="0.01"><br><br>

    <button type="submit">Guardar</button>
</form>

</body>
</html>
