<?php
// variables globales
global $authorModel, $isAdmin;

$authors = $authorModel->getAll();
// codigo HTML
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autores - Biblioteca</title>
    <style></style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>👥 Gestión de Autores</h1>
                <span class="user-role">Rol: <?= $_SESSION['role'] === 'admin' ? 'Administrador' : 'Lector' ?></span>
            </div>
            <?php if ($isAdmin): ?>
                <a href="authors.php?action=create" class="btn btn-primary">➕ Nuevo Autor</a>
            <?php endif; ?>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <?php if (empty($authors)): ?>
            <div class="empty-state">
                <h3>No hay autores registrados</h3>
                <p>Comienza agregando el primer autor al sistema.</p>
                <?php if ($isAdmin): ?>
                    <a href="authors.php?action=create" class="btn btn-primary">Agregar Primer Autor</a>
                <?php else: ?>
                    <p class="read-only">Solo los administradores pueden agregar autores</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Nacionalidad</th>
                        <?php if ($isAdmin): ?>
                            <th>Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($authors as $author): ?>
                    <tr>
                        <td><?= $author['id_author'] ?></td>
                        <td><?= htmlspecialchars($author['first_name']) ?></td>
                        <td><?= htmlspecialchars($author['last_name']) ?></td>
                        <td><?= htmlspecialchars($author['nationality']) ?></td>
                        <?php if ($isAdmin): ?>
                            <td class="actions">
                                <a href="authors.php?action=edit&id=<?= $author['id_author'] ?>" class="btn btn-edit"> Editar</a>
                                <a href="authors.php?action=delete&id=<?= $author['id_author'] ?>" 
                                   class="btn btn-delete" 
                                   onclick="return confirm('¿Estás seguro de eliminar este autor?')"> Eliminar</a>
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
