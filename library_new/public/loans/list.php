<?php
// variables globales
global $loanModel, $isAdmin, $currentUserId;

if ($isAdmin) {
    $loans = $loanModel->getActiveLoans();
    $stats = $loanModel->getStats();
} else {
    // los usuarios normales(lectores) solo veran sus prestamos
    $loans = $loanModel->getUserLoans($currentUserId);
    $stats = [];
}
//empieza el codigo HTML
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Préstamos - Biblioteca</title>
    <style></style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1> Gestión de Préstamos</h1>
                <span class="user-role">Rol: <?= $isAdmin ? 'Administrador' : 'Lector' ?></span>
            </div>
            <div>
                <?php if ($isAdmin): ?>
                    <a href="loans.php?action=create" class="btn btn-primary"> Nuevo Préstamo</a>
                <?php endif; ?>
                <a href="loans.php?action=history" class="btn btn-info"> Mi Historial</a>
            </div>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <?php if ($isAdmin && !empty($stats)): ?>
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?= $stats['active_loans'] ?></div>
                    <div class="stat-label">Préstamos Activos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $stats['total_loans'] ?></div>
                    <div class="stat-label">Total Préstamos</div>
                </div>
                <?php if ($stats['most_borrowed']): ?>
                    <div class="stat-card">
                        <div class="stat-number"></div>
                        <div class="stat-label">Más Prestado:<br><?= htmlspecialchars($stats['most_borrowed']['title']) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($loans)): ?>
            <div class="empty-state">
                <h3>No hay préstamos <?= $isAdmin ? 'activos' : 'tus préstamos' ?></h3>
                <p><?= $isAdmin ? 'Todos los libros están disponibles' : 'No tienes libros prestados actualmente' ?></p>
                <?php if ($isAdmin): ?>
                    <a href="loans.php?action=create" class="btn btn-primary">Registrar Primer Préstamo</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Libro</th>
                        <th>Autor</th>
                        <th>ISBN</th>
                        <?php if ($isAdmin): ?>
                            <th>Usuario</th>
                        <?php endif; ?>
                        <th>Fecha Préstamo</th>
                        <th>Estado</th>
                        <?php if ($isAdmin): ?>
                            <th>Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($loans as $loan): ?>
                    <tr>
                        <td><?= $loan['id_loan'] ?></td>
                        <td><?= htmlspecialchars($loan['title']) ?></td>
                        <td><?= htmlspecialchars($loan['first_name'] . ' ' . $loan['last_name']) ?></td>
                        <td><?= htmlspecialchars($loan['isbn']) ?></td>
                        <?php if ($isAdmin): ?>
                            <td><?= htmlspecialchars($loan['user_name']) ?> (<?= $loan['username'] ?>)</td>
                        <?php endif; ?>
                        <td><?= $loan['loan_date'] ?></td>
                        <td>
                            <?php if ($loan['return_date']): ?>
                                <span class="status-returned"> Devuelto</span>
                            <?php else: ?>
                                <span class="status-active"> Prestado</span>
                            <?php endif; ?>
                        </td>
                        <?php if ($isAdmin && !$loan['return_date']): ?>
                            <td class="actions">
                                <a href="loans.php?action=return&id=<?= $loan['id_loan'] ?>" 
                                   class="btn btn-success"
                                   onclick="return confirm('¿Registrar devolución de este libro?')">
                                    Devolver
                                </a>
                            </td>
                        <?php elseif ($isAdmin): ?>
                            <td>-</td>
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