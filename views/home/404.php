<?php
$breadcrumbs = [['Inici', '/'], ['Pàgina no trobada']];
require __DIR__ . '/../layouts/header.php';
?>

<div class="text-center py-5">
    <h1 class="display-1 fw-bold">404</h1>

    <h2>Pàgina no trobada</h2>

    <p class="text-muted">
        La pàgina o la tasca que busques no existeix.
    </p>

    <a href="<?= Router::url('/') ?>" class="btn btn-primary">
        <i class="bi bi-house"></i> Tornar a l'inici
    </a>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
