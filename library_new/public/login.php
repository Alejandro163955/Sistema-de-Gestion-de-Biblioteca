<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // procesar login directamente
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/core/Database.php';
    require_once __DIR__ . '/../app/models/User.php';
    
    $errors = [];
    
    if (empty($_POST['username']) || empty($_POST['password'])) {
        $errors[] = "Usuario y contraseña son requeridos";
    }
    
    if (empty($errors)) {
        try {
            $userModel = new User();
            $user = $userModel->verifyCredentials($_POST['username'], $_POST['password']);
            
            if ($user) {
                session_start();
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];
                
                $_SESSION['success'] = "¡Bienvenido " . $user['full_name'] . "!";
                header('Location: dashboard.php');
                exit;
            } else {
                $errors[] = "Credenciales incorrectas";
            }
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
    
    $old = $_POST;
} else {
    $errors = [];
    $old = [];
}

// aqui ya viene el HTML para mostrar el formulario de login
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Biblioteca</title>
    <style></style>
</head>
<body>
    <div class="container">
        <h2> Iniciar Sesión</h2>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <div class="error"><?= $error ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Usuario o Email:</label>
                <input type="text" id="username" name="username" 
                       value="<?= htmlspecialchars($old['username'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn"> Iniciar Sesión</button>
        </form>

        <div class="links">
            <p>¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
        </div>
    </div>
</body>
</html>