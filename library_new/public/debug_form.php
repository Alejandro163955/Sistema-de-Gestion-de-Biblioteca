<?php
echo "<h2>🔍 DEBUG FORMULARIO</h2>";

// mostramos informacion del servidor
echo "<h3>Información del Request:</h3>";
echo "Método: " . $_SERVER['REQUEST_METHOD'] . "<br>";
echo "SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "PHP_SELF: " . $_SERVER['PHP_SELF'] . "<br>";

// se muestran los datos POST
echo "<h3>Datos POST:</h3>";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
} else {
    echo "No hay datos POST<br>";
}

// se muestran los datos GET
echo "<h3>Datos GET:</h3>";
echo "<pre>";
print_r($_GET);
echo "</pre>";

// y aqui probamos si el controlador funciona
echo "<h3>Probando Controlador:</h3>";
try {
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    $auth = new AuthController();
    echo "✅ AuthController cargado correctamente<br>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}