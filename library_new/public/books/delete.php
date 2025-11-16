<?php
// variables globales
global $bookModel, $id;

if ($id) {
    try {
        if ($bookModel->delete($id)) {
            $_SESSION['success'] = "Libro eliminado exitosamente";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
}
header('Location: books.php');
exit;