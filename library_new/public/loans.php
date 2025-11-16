<?php
// con esto verificamos la sesion y los permisos
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$isAdmin = ($_SESSION['role'] === 'admin');
$currentUserId = $_SESSION['user_id'];
require_once __DIR__ . '/../app/models/Loan.php';

// aqui utilice variables globales
$loanModel = new Loan();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// se verifican los permisos para acciones de administracion
if (in_array($action, ['create', 'return']) && !$isAdmin) {
    $_SESSION['error'] = "No tienes permisos para realizar esta acción";
    header('Location: loans.php');
    exit;
}

// router simple
switch ($action) {
    case 'create':
        require 'loans/create.php';
        break;
    case 'return':
        require 'loans/return.php';
        break;
    case 'history':
        require 'loans/history.php';
        break;
    default:
        require 'loans/list.php';
        break;
}