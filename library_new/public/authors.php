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
require_once __DIR__ . '/../app/models/Author.php';

// aqui utilice variables globales
$authorModel = new Author();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// aqui verificamos los permisos para acciones de modificacion
if (in_array($action, ['create', 'edit', 'delete']) && !$isAdmin) {
    $_SESSION['error'] = "No tienes permisos para realizar esta acción";
    header('Location: authors.php');
    exit;
}

// router simple
switch ($action) {
    case 'create':
        require 'authors/create.php';
        break;
    case 'edit':
        require 'authors/edit.php';
        break;
    case 'delete':
        require 'authors/delete.php';
        break;
    default:
        require 'authors/list.php';
        break;
}