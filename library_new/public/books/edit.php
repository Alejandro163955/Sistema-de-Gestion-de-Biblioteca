<?php
// variables globales
global $bookModel, $isAdmin, $id;

if (!$id) {
    header('Location: books.php');
    exit;
}

// con esto obtengo libro y autores
$book = $bookModel->getById($id);
$authors = $bookModel->getAuthors();

if (!$book) {
    $_SESSION['error'] = "Libro no encontrado";
    header('Location: books.php');
    exit;
}

$errors = [];
$old = $book;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // validaciones
    if (empty($_POST['isbn'])) $errors[] = "El ISBN es requerido";
    if (empty($_POST['title'])) $errors[] = "El título es requerido";
    if (empty($_POST['id_author'])) $errors[] = "El autor es requerido";
    
    // valido el ano
    if (!empty($_POST['publication_year']) && !is_numeric($_POST['publication_year'])) {
        $errors[] = "El año de publicación debe ser un número";
    }
    
    if (empty($errors)) {
        try {
            $bookData = [
                'isbn' => trim($_POST['isbn']),
                'title' => trim($_POST['title']),
                'publication_year' => trim($_POST['publication_year']),
                'id_author' => $_POST['id_author']
            ];
            
            if ($bookModel->update($id, $bookData)) {
                $_SESSION['success'] = "Libro actualizado exitosamente";
                header('Location: books.php');
                exit;
            }
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
    $old = $_POST;
}
// codigo HTML
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Libro - Biblioteca</title>
    <style></style>
</head>
<body>
    <div class="container">
        <h2>Editar Libro: <?= htmlspecialchars($book['title']) ?></h2>

        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <div class="error"><?= $error ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <form method="POST" action="books.php?action=edit&id=<?= $id ?>">
            <div class="form-group">
                <label for="isbn">ISBN:</label>
                <input type="text" id="isbn" name="isbn" 
                       value="<?= htmlspecialchars($old['isbn']) ?>" 
                       placeholder="Ej: 978-1234567890" required>
                <div class="help-text">Código único identificador del libro</div>
            </div>

            <div class="form-group">
                <label for="title">Título:</label>
                <input type="text" id="title" name="title" 
                       value="<?= htmlspecialchars($old['title']) ?>" 
                       placeholder="Título completo del libro" required>
            </div>

            <div class="form-group">
                <label for="publication_year">Año de Publicación:</label>
                <input type="number" id="publication_year" name="publication_year" 
                       value="<?= htmlspecialchars($old['publication_year']) ?>" 
                       placeholder="Ej: 2020" min="1000" max="2030">
                <div class="help-text">Opcional - Año en que se publicó el libro</div>
            </div>

            <div class="form-group">
                <label for="id_author">Autor:</label>
                <select id="id_author" name="id_author" required>
                    <option value="">Seleccione un autor</option>
                    <?php foreach ($authors as $author): ?>
                        <option value="<?= $author['id_author'] ?>" 
                            <?= ($old['id_author'] == $author['id_author']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($author['first_name'] . ' ' . $author['last_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary"> Actualizar Libro</button>
            <a href="books.php" class="btn btn-secondary"> Cancelar</a>
        </form>
    </div>
</body>
</html>