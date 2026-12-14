<?php
$breadcrumbs = [['Inici', '/'], ['Tasques', '/tasques'], ['Nova tasca']];

// Valor escrit anteriorment si la validació ha fallat
$nom = $_SESSION['old_nom'] ?? '';
unset($_SESSION['old_nom']);

require __DIR__ . '/../layouts/header.php';
?>

<h1>Nova tasca</h1>

<div class="card shadow-sm mt-3">
    <div class="card-body">

        <form method="POST" action="<?= Router::url('/tasques') ?>" novalidate>

            <div class="mb-3">
                <label for="nom" class="form-label">Nom de la tasca</label>

                <input
                    type="text"
                    class="form-control"
                    id="nom"
                    name="nom"
                    value="<?= htmlspecialchars($nom) ?>"
                    placeholder="Escriu el nom de la tasca"
                >
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Guardar
            </button>

            <a href="<?= Router::url('/tasques') ?>" class="btn btn-secondary">
                Cancel·lar
            </a>

        </form>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
