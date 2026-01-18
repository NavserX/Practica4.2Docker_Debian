<?php
// Configuración de variables (Lógica PHP)
$nombreSitio = "Practica 4.2 Docker";
$anioActual = date("Y");
$usuario = "Sergio Navarro";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nombreSitio; ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            background-color: #f4f4f9;
            color: #333;
        }
        header {
            background: #35495e;
            color: white;
            padding: 1rem 0;
            text-align: center;
        }
        .container {
            width: 80%;
            margin: auto;
            overflow: hidden;
            padding: 2rem;
            background: white;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        footer {
            text-align: center;
            padding: 2rem;
            font-size: 0.9rem;
            color: #777;
        }
    </style>
</head>
<body>

    <header>
        <h1>Bienvenido a <?php echo $nombreSitio; ?></h1>
    </header>

    <div class="container">
        <h2>Hola, <?php echo $usuario; ?> 👋</h2>
        <p>Hoy es: <strong><?php echo date("d/m/Y"); ?></strong></p>
        
        <hr>
        
        <h3>¿Qué es PHP?</h3>
        <p>PHP es un lenguaje de programación de lado del servidor. Esto significa que el código se ejecuta en el servidor antes de que el usuario vea la página en su navegador.</p>
        
        
    </div>

    <footer>
        <p>&copy; <?php echo $anioActual; ?></p>
    </footer>

</body>
</html>
