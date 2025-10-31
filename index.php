<?php
session_start();

$USUARIO_VALIDO = "admin";
$PASSWORD_VALIDO = "123";

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $user = isset($_POST['username']) ? trim($_POST['username']) : '';
    $pass = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($user) || empty($pass)) {
        $error_message = "Error: Todos los campos de usuario y contraseña son obligatorios.";
    } 
    
    elseif ($user === $USUARIO_VALIDO && $pass === $PASSWORD_VALIDO) {
        
        $_SESSION['logged'] = true;
        
        header("Location: dashboard.php");
        exit(); 
    } 
    
    else {
        $error_message = "Error: Usuario o contraseña incorrectos. Por favor, inténtelo de nuevo.";
    }
}

if (isset($_SESSION['logged']) && $_SESSION['logged'] === true) {
    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Evaluación Práctica R2</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f4f4f4; }
        .login-container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); width: 300px; }
        .error { color: #d9534f; font-weight: bold; margin-bottom: 15px; border: 1px solid #d9534f; padding: 10px; border-radius: 4px; }
        h2 { text-align: center; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="password"] { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #5cb85c; border: none; color: white; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #4cae4c; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Inicio de Sesión</h2>
    
    <?php if (!empty($error_message)): ?>
        <div class="error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div>
            <label for="username">Usuario:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div>
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Entrar</button>
    </form>
</div>

</body>
</html>