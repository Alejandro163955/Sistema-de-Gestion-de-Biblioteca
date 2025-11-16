<?php
// variables globales
global $loanModel, $id;

if (!$id) {
    header('Location: loans.php');
    exit;
}

// y con esto registramos una devolucion
try {
    if ($loanModel->returnBook($id)) {
        $_SESSION['success'] = "Devolución registrada exitosamente";
    } else {
        $_SESSION['error'] = "No se pudo registrar la devolución. El préstamo puede no existir o ya estar devuelto.";
    }
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
}

header('Location: loans.php');
exit;