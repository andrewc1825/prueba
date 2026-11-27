<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi primer proyecto Laravel</title>
    <style>
        body {
            background: #f3f4f6;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .contenedor {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px #0002;
        }

        h1 { color: #ef4444; }

        button {
            background: #ef4444;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>¡Hola, Laravel!</h1>
        <p>Mi primer Frontend desarrollado con Laravel y Blade.</p>
        <button onclick="alert('Laravel funciona correctamente')">
            Comenzar
        </button>
    </div>
</body>
</html>