<?php
// variables globales
global $authorModel, $isAdmin, $id;

if (!$id) {
    header('Location: authors.php');
    exit;
}

$author = $authorModel->getById($id);
if (!$author) {
    $_SESSION['error'] = "Autor no encontrado";
    header('Location: authors.php');
    exit;
}

$errors = [];
$old = $author;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['first_name'])) $errors[] = "El nombre es requerido";
    if (empty($_POST['last_name'])) $errors[] = "El apellido es requerido";
    
    if (empty($errors)) {
        try {
            $authorData = [
                'first_name' => trim($_POST['first_name']),
                'last_name' => trim($_POST['last_name']),
                'nationality' => trim($_POST['nationality'])
            ];
            
            if ($authorModel->update($id, $authorData)) {
                $_SESSION['success'] = "Autor actualizado exitosamente";
                header('Location: authors.php');
                exit;
            }
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
    $old = $_POST;
}
// codigo Html
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Autor - Biblioteca</title>
    <style></style>
</head>
<body>
    <div class="container">
        <h2>Editar Autor: <?= htmlspecialchars($author['first_name'] . ' ' . $author['last_name']) ?></h2>

        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <div class="error"><?= $error ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <form method="POST" action="authors.php?action=edit&id=<?= $id ?>">
            <div class="form-group">
                <label for="first_name">Nombre:</label>
                <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($old['first_name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="last_name">Apellido:</label>
                <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($old['last_name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="nationality">Nacionalidad:</label>
                <input type="text" id="nationality" name="nationality" value="<?= htmlspecialchars($old['nationality']) ?>">
            </div>
            <button type="submit" class="btn btn-primary"> Actualizar Autor</button>
            <a href="authors.php" class="btn btn-secondary"> Cancelar</a>
        </form>
    </div>
</body>
</html>