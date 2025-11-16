<?php
// aqui accedo las variables globales
global $loanModel, $isAdmin, $currentUserId;

if ($isAdmin) {
    // con esto el que tiene el rol de admin puede ver el histotial de prestamos
    $loans = $loanModel->getAllLoans();
    $pageTitle = "Historial Completo de Préstamos";
} else {
    // y con esto los que tienen el rol de usuario pueden ver su historial
    $loans = $loanModel->getUserLoans($currentUserId);
    $pageTitle = "Mi Historial de Préstamos";
}
// empieza el codigo HTML 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Biblioteca</title>
    <style></style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1> <?= $pageTitle ?></h1>
                <span class="user-role">Rol: <?= $isAdmin ? 'Administrador' : 'Lector' ?></span>
            </div>
            <a href="loans.php" class="btn btn-secondary">← Volver a Préstamos</a>
        </div>

        <?php if (empty($loans)): ?>
            <div class="empty-state">
                <h3>No hay registros de préstamos</h3>
                <p><?= $isAdmin ? 'No se han registrado préstamos en el sistema' : 'No tienes historial de préstamos' ?></p>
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
                        <th>Fecha Devolución</th>
                        <th>Estado</th>
                        <th>Duración</th>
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
                        <td><?= $loan['return_date'] ?: '-' ?></td>
                        <td>
                            <?php if ($loan['return_date']): ?>
                                <span class="status-returned"> Devuelto</span>
                            <?php else: ?>
                                <span class="status-active"> Prestado</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($loan['return_date']): ?>
                                <?php
                                $start = new DateTime($loan['loan_date']);
                                $end = new DateTime($loan['return_date']);
                                $diff = $start->diff($end);
                                echo $diff->days . ' días';
                                ?>
                            <?php else: ?>
                                <?php
                                $start = new DateTime($loan['loan_date']);
                                $now = new DateTime();
                                $diff = $start->diff($now);
                                echo '<span class="duration">' . $diff->days . ' días</span>';
                                ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <p><a href="dashboard.php" class="btn">← Volver al Dashboard</a></p>
    </div>
</body>
</html>