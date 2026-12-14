<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="hero text-center">
    <i class="bi bi-check2-circle display-1"></i>

    <h1 class="mt-3">Benvingut al gestor de tasques</h1>

    <p class="lead">
        Organitza i administra les teves tasques fàcilment.
    </p>

    <a href="<?= Router::url('/tasques') ?>" class="btn btn-primary btn-lg mt-3">
        <i class="bi bi-list-task"></i> Veure les tasques
    </a>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
