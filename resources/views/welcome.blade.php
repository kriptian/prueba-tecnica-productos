<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD de Productos</title>

    {{-- Esta línea es la que carga nuestro Vue --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{-- Y aquí le decimos dónde poner el CRUD --}}
    <div id="app">
        <product-crud></product-crud>
    </div>
</body>
</html>