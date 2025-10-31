<?php
session_start();

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Evaluación R2</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        h1 { color: #333; border-bottom: 2px solid #5cb85c; padding-bottom: 10px; }
        .links-section a { display: inline-block; padding: 10px 15px; margin-right: 10px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        .links-section a:hover { background-color: #0056b3; }
        .logout { margin-top: 20px; text-align: right; }
        .logout a { color: #d9534f; text-decoration: none; font-weight: bold; }
        .logout a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <div class="logout">
        <p>Bienvenido, Admin | <a href="logout.php">Cerrar Sesión</a></p>
    </div>

    <h1>🚀 Dashboard de la Evaluación Práctica R2</h1>
    
    <p>Este panel principal centraliza el acceso a los módulos desarrollados para la evaluación, cumpliendo con la estructura de autenticación y redirección.</p>
    
    <h2>Módulos de Ejercicios</h2>
    
    <div class="links-section">
        <a href="calculo_figuras.php">🔢 Ejercicio 2: Cálculo de Figuras</a>
        
        <a href="cuadrantes.php">📐 Ejercicio 3: Identificación de Cuadrantes</a>
    </div>

    <p style="margin-top: 20px;">* Recuerda que el Login (Ejercicio 1) ya está implementado al inicio del flujo.</p>
</div>

</body>
</html>