<?php
// iniciar sesion para poder destruirla
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// se destruye toda la sesion
session_destroy();

// redirigir al login
header('Location: login.php');
exit;