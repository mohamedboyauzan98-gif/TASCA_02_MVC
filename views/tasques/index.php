<?php
$breadcrumbs = [['Inici', '/'], ['Tasques']];
require __DIR__ . '/../layouts/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Les meves tasques</h1>
        <p class="text-muted">Total de tasques: <?= (int)$total ?></p>
    </div>

    <a href="<?= Router::url('/tasques/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Nova tasca
    </a>
</div>

<?php if (empty($tasques)): ?>

    <div class="empty-state text-center py-5">
        <i class="bi bi-inbox display-1"></i>
        <h3>No hi ha tasques</h3>
        <p>Crea la teva primera tasca.</p>
    </div>

<?php else: ?>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Accions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($tasques as $tasca): ?>
                        <tr>
                            <td><?= (int)$tasca['id'] ?></td>
                            <td><?= htmlspecialchars($tasca['nom']) ?></td>

                            <td>
                                <a href="<?= Router::url('/tasques/' . $tasca['id'] . '/edit') ?>"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>

                                <form method="POST"
                                      action="<?= Router::url('/tasques/' . $tasca['id'] . '/delete') ?>"
                                      class="d-inline"
                                      onsubmit="return confirm('Segur que vols eliminar aquesta tasca?')">

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
