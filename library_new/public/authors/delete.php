<?php
// variables globales
global $authorModel, $id;

if ($id) {
    try {
        if ($authorModel->delete($id)) {
            $_SESSION['success'] = "Autor eliminado exitosamente";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
}
header('Location: authors.php');
exit;