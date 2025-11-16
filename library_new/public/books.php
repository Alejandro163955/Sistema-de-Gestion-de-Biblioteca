<?php
// con esto verificamos sesion y permisos
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$isAdmin = ($_SESSION['role'] === 'admin');
require_once __DIR__ . '/../app/models/Book.php';

// aqui utilice variables globales
$bookModel = new Book();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// aqui verificamos los permisos para acciones de modificacion
if (in_array($action, ['create', 'edit', 'delete']) && !$isAdmin) {
    $_SESSION['error'] = "No tienes permisos para realizar esta acción";
    header('Location: books.php');
    exit;
}

// router simple
switch ($action) {
    case 'create':
        require 'books/create.php';
        break;
    case 'edit':
        require 'books/edit.php';
        break;
    case 'delete':
        require 'books/delete.php';
        break;
    default:
        require 'books/list.php';
        break;
}