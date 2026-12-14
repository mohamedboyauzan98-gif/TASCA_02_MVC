<?php require_once __DIR__ . '/../../helpers/FlashMessages.php'; ?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestor de tasques MVC</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= Router::url('/assets/css/style.css') ?>">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="<?= Router::url('/') ?>">
            <i class="bi bi-check2-square"></i> Gestor de tasques
        </a>

        <div>
            <a href="<?= Router::url('/tasques') ?>" class="btn btn-outline-light">
                Tasques
            </a>
        </div>

    </div>
</nav>

<main class="container py-4">

<?php
// Breadcrumbs: cada vista pot definir $breadcrumbs = [['Text', '/ruta'], ['Actual']]
if (!empty($breadcrumbs)): ?>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <?php foreach ($breadcrumbs as $i => $crumb): ?>
                <?php if ($i === count($breadcrumbs) - 1 || empty($crumb[1])): ?>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($crumb[0]) ?></li>
                <?php else: ?>
                    <li class="breadcrumb-item"><a href="<?= Router::url($crumb[1]) ?>"><?= htmlspecialchars($crumb[0]) ?></a></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ol>
    </nav>
<?php endif; ?>

<?php FlashMessages::display(); ?>
