<?php
session_start();
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header("Location: index.php");
    exit();
}

$rect_result = $cil_result = "";
$error_message = "";
$pi = 3.14159;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    function validate_input($value) {
        if (!is_numeric($value) || $value <= 0) {
            return false;
        }
        return true;
    }

    if (isset($_POST['calculate_rect'])) {
        $base = isset($_POST['base']) ? $_POST['base'] : '';
        $altura = isset($_POST['altura']) ? $_POST['altura'] : '';

        if (!validate_input($base) || !validate_input($altura)) {
            $error_message = "Error en Rectángulo: La base y la altura deben ser valores numéricos y positivos.";
        } else {
            $area = $base * $altura;
            $perimetro = 2 * ($base + $altura);
            $rect_result = "Área: " . number_format($area, 2) . " | Perímetro: " . number_format($perimetro, 2);
        }
    }

    if (isset($_POST['calculate_cil'])) {
        $radio = isset($_POST['radio']) ? $_POST['radio'] : '';
        $h_cil = isset($_POST['h_cil']) ? $_POST['h_cil'] : '';

        if (!validate_input($radio) || !validate_input($h_cil)) {
            $error_message = "Error en Cilindro: El radio y la altura deben ser valores numéricos y positivos.";
        } else {
            $volumen = $pi * pow($radio, 2) * $h_cil;
            $area_total = 2 * $pi * $radio * ($radio + $h_cil);
            $cil_result = "Volumen: " . number_format($volumen, 2) . " | Área Total: " . number_format($area_total, 2);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2: Cálculo de Figuras</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        .module { border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .error { color: #d9534f; font-weight: bold; margin-bottom: 15px; padding: 10px; background-color: #fdd; border: 1px solid #d9534f; border-radius: 4px; }
        .success { color: #5cb85c; font-weight: bold; margin-top: 10px; }
        input[type="text"] { padding: 8px; margin-right: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 15px; background-color: #5cb85c; border: none; color: white; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔢 Ejercicio 2: Cálculo de Área y Volumen</h1>
        <p><a href="dashboard.php">← Volver al Dashboard</a></p>

        <?php if (!empty($error_message)): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="module">
            <h3>Cálculo de Rectángulo (Área y Perímetro)</h3>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <label for="base">Base:</label>
                <input type="text" id="base" name="base" required value="<?php echo isset($_POST['base']) ? htmlspecialchars($_POST['base']) : ''; ?>">
                
                <label for="altura">Altura:</label>
                <input type="text" id="altura" name="altura" required value="<?php echo isset($_POST['altura']) ? htmlspecialchars($_POST['altura']) : ''; ?>">
                
                <button type="submit" name="calculate_rect">Calcular Rectángulo</button>
            </form>
            <?php if (!empty($rect_result)): ?>
                <p class="success">Resultado: <?php echo $rect_result; ?></p>
            <?php endif; ?>
        </div>

        <div class="module">
            <h3>Cálculo de Cilindro (Área Total y Volumen)</h3>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <label for="radio">Radio:</label>
                <input type="text" id="radio" name="radio" required value="<?php echo isset($_POST['radio']) ? htmlspecialchars($_POST['radio']) : ''; ?>">
                
                <label for="h_cil">Altura:</label>
                <input type="text" id="h_cil" name="h_cil" required value="<?php echo isset($_POST['h_cil']) ? htmlspecialchars($_POST['h_cil']) : ''; ?>">
                
                <button type="submit" name="calculate_cil">Calcular Cilindro</button>
            </form>
            <?php if (!empty($cil_result)): ?>
                <p class="success">Resultado: <?php echo $cil_result; ?></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>