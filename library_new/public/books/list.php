<?php
// variables globales
global $bookModel, $isAdmin;

$books = $bookModel->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libros - Biblioteca</title>
    <style></style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1> Gestión de Libros</h1>
                <span class="user-role">Rol: <?= $_SESSION['role'] === 'admin' ? 'Administrador' : 'Lector' ?></span>
            </div>
            <?php if ($isAdmin): ?>
                <a href="books.php?action=create" class="btn btn-primary">➕ Nuevo Libro</a>
            <?php endif; ?>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <?php if (empty($books)): ?>
            <div class="empty-state">
                <h3>No hay libros registrados</h3>
                <p>Comienza agregando el primer libro al sistema.</p>
                <?php if ($isAdmin): ?>
                    <a href="books.php?action=create" class="btn btn-primary">Agregar Primer Libro</a>
                <?php else: ?>
                    <p class="read-only">Solo los administradores pueden agregar libros</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ISBN</th>
                        <th>Título</th>
                        <th>Año</th>
                        <th>Autor</th>
                        <?php if ($isAdmin): ?>
                            <th>Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= $book['id_book'] ?></td>
                        <td><span class="isbn"><?= htmlspecialchars($book['isbn']) ?></span></td>
                        <td><?= htmlspecialchars($book['title']) ?></td>
                        <td><?= $book['publication_year'] ?: '-' ?></td>
                        <td><?= htmlspecialchars($book['first_name'] . ' ' . $book['last_name']) ?></td>
                        <?php if ($isAdmin): ?>
                            <td class="actions">
                                <a href="books.php?action=edit&id=<?= $book['id_book'] ?>" class="btn btn-edit"> Editar</a>
                                <a href="books.php?action=delete&id=<?= $book['id_book'] ?>" 
                                   class="btn btn-delete" 
                                   onclick="return confirm('¿Estás seguro de eliminar este libro?')"> Eliminar</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <p><a href="dashboard.php" class="btn">← Volver al Dashboard</a></p>
    </div>
</body>
</html>