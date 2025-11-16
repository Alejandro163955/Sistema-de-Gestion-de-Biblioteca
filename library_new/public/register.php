<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // esto lo usamos para procesar el registro directamente
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/core/Database.php';
    require_once __DIR__ . '/../app/models/User.php';
    
    $errors = [];
    
    // validaciones
    if (empty($_POST['username'])) {
        $errors[] = "El nombre de usuario es requerido";
    }
    if (empty($_POST['email'])) {
        $errors[] = "El email es requerido";
    }
    if (empty($_POST['full_name'])) {
        $errors[] = "El nombre completo es requerido";
    }
    if (empty($_POST['password'])) {
        $errors[] = "La contraseña es requerida";
    }
    
    if (empty($errors)) {
        try {
            $user = new User();
            $result = $user->create([
                'username' => trim($_POST['username']),
                'password' => $_POST['password'],
                'email' => trim($_POST['email']),
                'full_name' => trim($_POST['full_name']),
                'role' => 'reader'
            ]);
            
            if ($result) {
                session_start();
                $_SESSION['success'] = "¡Registro exitoso! Ahora puedes iniciar sesión.";
                header('Location: login.php');
                exit;
            }
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
    
    // si hay una equivocacion, se va a reflejar
    $old = $_POST;
} else {
    $errors = [];
    $old = [];
}

// aqui empieza el HTML para mostrar el formulario
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Biblioteca</title>
    <style></style>
</head>
<body>
    <div class="container">
        <h2> Registro de Usuario</h2>
        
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
                <label for="username">Nombre de Usuario:</label>
                <input type="text" id="username" name="username" 
                       value="<?= htmlspecialchars($old['username'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" 
                       value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="full_name">Nombre Completo:</label>
                <input type="text" id="full_name" name="full_name" 
                       value="<?= htmlspecialchars($old['full_name'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn"> Registrarse</button>
        </form>

        <div class="links">
            <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
        </div>
    </div>
</body>
</html>