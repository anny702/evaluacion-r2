<?php
session_start();
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header("Location: index.php");
    exit();
}

$cuadrante_result = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $x = isset($_POST['coord_x']) ? $_POST['coord_x'] : '';
    $y = isset($_POST['coord_y']) ? $_POST['coord_y'] : '';

    if (!is_numeric($x) || !is_numeric($y)) {
        $error_message = "Error: Las coordenadas X e Y deben ser valores numéricos.";
    } else {
        $x = (float)$x;
        $y = (float)$y;

        if ($x == 0 && $y == 0) {
            $cuadrante_result = "El punto está en el **Origen** (0,0).";
        } 
        elseif ($x == 0) {
            $cuadrante_result = "El punto está sobre el **Eje Y** (Ordenadas).";
        } 
        elseif ($y == 0) {
            $cuadrante_result = "El punto está sobre el **Eje X** (Abscisas).";
        } 
        elseif ($x > 0 && $y > 0) {
            $cuadrante_result = "El punto se encuentra en el **I Cuadrante**. ($x, $y)";
        } 
        elseif ($x < 0 && $y > 0) {
            $cuadrante_result = "El punto se encuentra en el **II Cuadrante**. ($x, $y)";
        } 
        elseif ($x < 0 && $y < 0) {
            $cuadrante_result = "El punto se encuentra en el **III Cuadrante**. ($x, $y)";
        } 
        elseif ($x > 0 && $y < 0) {
            $cuadrante_result = "El punto se encuentra en el **IV Cuadrante**. ($x, $y)";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3: Identificación de Cuadrantes</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); display: flex; gap: 30px; }
        .form-section { flex: 1; }
        .image-section { flex: 1; text-align: center; }
        .error { color: #d9534f; font-weight: bold; margin-bottom: 15px; padding: 10px; background-color: #fdd; border: 1px solid #d9534f; border-radius: 4px; }
        .result { margin-top: 20px; padding: 15px; border-radius: 5px; background-color: #e6ffe6; border: 1px solid #5cb85c; font-weight: bold; color: #333; }
        input[type="text"] { padding: 8px; margin-right: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 15px; background-color: #007bff; border: none; color: white; border-radius: 4px; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-section">
            <h1>📐 Ejercicio 3: Identificación de Cuadrantes</h1>
            <p><a href="dashboard.php">← Volver al Dashboard</a></p>
            <p>Introduce las coordenadas X e Y para identificar su ubicación en el Plano Cartesiano.</p>

            <?php if (!empty($error_message)): ?>
                <div class="error"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <label for="coord_x">Coordenada X:</label>
                <input type="text" id="coord_x" name="coord_x" required value="<?php echo isset($_POST['coord_x']) ? htmlspecialchars($_POST['coord_x']) : ''; ?>">
                
                <label for="coord_y">Coordenada Y:</label>
                <input type="text" id="coord_y" name="coord_y" required value="<?php echo isset($_POST['coord_y']) ? htmlspecialchars($_POST['coord_y']) : ''; ?>">
                
                <button type="submit">Identificar Ubicación</button>
            </form>

            <?php if (!empty($cuadrante_result)): ?>
                <div class="result"><?php echo $cuadrante_result; ?></div>
            <?php endif; ?>
        </div>

        <div class="image-section">
            <h3>Plano Cartesiano de Referencia</h3>
            <img src="images/plano_cartesiano.png" alt="Plano Cartesiano con Cuadrantes I, II, III, IV y Ejes" style="max-width: 100%; height: auto; border: 1px solid #ccc;">
            <p style="font-size: small;">*Asegúrate de colocar la imagen **plano_cartesiano.png** en la carpeta **images/** de tu proyecto.</p>
        </div>
    </div>
</body>
</html>