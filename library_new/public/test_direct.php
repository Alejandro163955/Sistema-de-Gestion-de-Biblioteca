<?php
echo "<h2>🧪 PRUEBA DIRECTA</h2>";

if ($_POST) {
    echo "<h3 style='color: green;'>✅ FORMULARIO RECIBIDO</h3>";
    echo "<pre>"; print_r($_POST); echo "</pre>";
    
    // esto es para procesar directamente
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../app/core/Database.php';
    require_once __DIR__ . '/../app/models/User.php';
    
    try {
        $user = new User();
        $result = $user->create([
            'username' => $_POST['username'],
            'password' => $_POST['password'],
            'email' => $_POST['email'],
            'full_name' => $_POST['full_name'],
            'role' => 'reader'
        ]);
        
        if ($result) {
            echo "<h3 style='color: blue;'>✅ USUARIO CREADO EN BD</h3>";
        } else {
            echo "<h3 style='color: red;'>❌ ERROR AL CREAR USUARIO</h3>";
        }
    } catch (Exception $e) {
        echo "<h3 style='color: red;'>❌ EXCEPCIÓN: " . $e->getMessage() . "</h3>";
    }
}
?>

<form method="POST">
    <input type="text" name="username" value="testuser" required><br>
    <input type="email" name="email" value="test@test.com" required><br>
    <input type="text" name="full_name" value="Test User" required><br>
    <input type="password" name="password" value="123456" required><br>
    <button type="submit">PROBAR DIRECTAMENTE</button>
</form>