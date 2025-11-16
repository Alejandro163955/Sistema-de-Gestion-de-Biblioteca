<?php
// iniciar sesion
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// con esto se verifica si el usuario esta autenticado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// aqui el HTML para el dashboard
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Biblioteca</title>
    <style></style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1> Sistema de Gestión de Biblioteca</h1>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            
            <div class="user-info">
                <h2>¡Bienvenido, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h2>
                <p><strong>Usuario:</strong> <?= htmlspecialchars($_SESSION['username']) ?> | 
                   <strong>Rol:lector </strong> <?= htmlspecialchars($_SESSION['role']) ?></p>
            </div>
        </div>

        <div class="menu">
            <a href="authors.php" class="menu-card">
                <h3>👥 Autores</h3>
                <p>Gestionar autores del sistema</p>
            </a>
            
            <a href="books.php" class="menu-card">
                <h3> Libros</h3>
                <p>Gestionar libros del sistema</p>
            </a>
            
            <a href="loans.php" class="menu-card">
                <h3> Préstamos</h3>
                <p>Gestionar préstamos de libros</p>
            </a>
            
           <a href="logout.php" class="menu-card">
            <h3> Cerrar Sesión</h3>
             </a>
        </div>
    </div>
</body>
</html>