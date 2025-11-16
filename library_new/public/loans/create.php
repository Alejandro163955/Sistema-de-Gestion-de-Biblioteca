<?php
// aqui accedoa las variables globales
global $loanModel, $isAdmin;

// con esto veo los libros disponibles y los usuarios
$availableBooks = $loanModel->getAvailableBooks();
$users = $loanModel->getUsers();

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // mas validaciones
    if (empty($_POST['id_book'])) $errors[] = "El libro es requerido";
    if (empty($_POST['id_user'])) $errors[] = "El usuario es requerido";
    if (empty($_POST['loan_date'])) $errors[] = "La fecha de préstamo es requerida";
    
    if (empty($errors)) {
        try {
            $loanData = [
                'id_book' => $_POST['id_book'],
                'id_user' => $_POST['id_user'],
                'loan_date' => $_POST['loan_date']
            ];
            
            if ($loanModel->create($loanData)) {
                $_SESSION['success'] = "Préstamo registrado exitosamente";
                header('Location: loans.php');
                exit;
            }
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
    $old = $_POST;
}
//aqui empieza el HTML de los prestamos 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Préstamo - Biblioteca</title>
    <style></style>
</head>
<body>
    <div class="container">
        <h2>Registrar Nuevo Préstamo</h2>

        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <div class="error"><?= $error ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <form method="POST" action="loans.php?action=create">
            <div class="form-group">
                <label for="id_user">Usuario:</label>
                <select id="id_user" name="id_user" required>
                    <option value="">Seleccione un usuario</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= $user['id_user'] ?>" 
                            <?= ($old['id_user'] ?? '') == $user['id_user'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user['full_name']) ?> (<?= $user['username'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="help-text">Seleccione el usuario que recibirá el libro</div>
            </div>

            <div class="form-group">
                <label for="id_book">Libro:</label>
                <select id="id_book" name="id_book" required>
                    <option value="">Seleccione un libro disponible</option>
                    <?php foreach ($availableBooks as $book): ?>
                        <option value="<?= $book['id_book'] ?>" 
                            <?= ($old['id_book'] ?? '') == $book['id_book'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($book['title']) ?> - <?= htmlspecialchars($book['first_name'] . ' ' . $book['last_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="help-text">Solo se muestran libros disponibles para préstamo</div>
                <?php if (empty($availableBooks)): ?>
                    <div class="error">No hay libros disponibles para préstamo en este momento</div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="loan_date">Fecha de Préstamo:</label>
                <input type="date" id="loan_date" name="loan_date" 
                       value="<?= $old['loan_date'] ?? date('Y-m-d') ?>" 
                       max="<?= date('Y-m-d') ?>" required>
                <div class="help-text">Fecha en que se realiza el préstamo (no puede ser futura)</div>
            </div>

            <button type="submit" class="btn btn-primary" <?= empty($availableBooks) ? 'disabled' : '' ?>> Registrar Préstamo</button>
            <a href="loans.php" class="btn btn-secondary"> Cancelar</a>
        </form>
    </div>

    <script>
        // Establecer fecha actual por defecto
        document.getElementById('loan_date').value = '<?= date('Y-m-d') ?>';
    </script>
</body>
</html>