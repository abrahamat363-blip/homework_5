<!DOCTYPE html>
<html>
<head>
    <title>Editar Producto</title>
</head>
<body>

<h1>Editar Producto ID: {{ $id }}</h1>

<form action="{{ route('products.update', $id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nombre:</label><br>
    <input type="text" name="name"><br><br>

    <label>Precio:</label><br>
    <input type="number" name="price" step="0.01"><br><br>

    <button type="submit">Actualizar</button>
</form>

</body>
</html>
