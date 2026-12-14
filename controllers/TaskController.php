<?php

require_once __DIR__ . '/../models/Tasca.php';
require_once __DIR__ . '/../helpers/FlashMessages.php';
require_once __DIR__ . '/../helpers/Validator.php';

/**
 * Controlador CRUD de tasques.
 * Valida les dades, crida el model i redirigeix amb missatges flash.
 */
class TaskController
{
    /** @var Tasca Model de tasques */
    private Tasca $model;

    public function __construct()
    {
        $this->model = new Tasca();
    }

    /**
     * Llista totes les tasques i el total.
     */
    public function index(): void
    {
        $tasques = $this->model->getAll();
        $total = count($tasques);

        require __DIR__ . '/../views/tasques/index.php';
    }

    /**
     * Mostra el formulari de creació.
     */
    public function create(): void
    {
        require __DIR__ . '/../views/tasques/create.php';
    }

    /**
     * Valida i guarda una tasca nova.
     */
    public function store(): void
    {
        $nom = $_POST['nom'] ?? '';
        $result = Validator::validateName($nom);

        if (!$result['valid']) {
            FlashMessages::set('error', $result['message']);
            $_SESSION['old_nom'] = $nom;
            $this->redirect('/tasques/create');
        }

        $this->model->create($result['value']);

        FlashMessages::set('success', 'Tasca creada correctament.');
        $this->redirect('/tasques');
    }

    /**
     * Mostra el formulari d'edició (404 si l'id no és vàlid o no existeix).
     */
    public function edit(string $id): void
    {
        $tasca = $this->findOr404($id);
        if ($tasca === null) {
            return;
        }

        require __DIR__ . '/../views/tasques/edit.php';
    }

    /**
     * Valida i actualitza una tasca.
     */
    public function update(string $id): void
    {
        $tasca = $this->findOr404($id);
        if ($tasca === null) {
            return;
        }

        $nom = $_POST['nom'] ?? '';
        $result = Validator::validateName($nom);

        if (!$result['valid']) {
            FlashMessages::set('error', $result['message']);
            $_SESSION['old_nom'] = $nom;
            $this->redirect('/tasques/' . (int)$id . '/edit');
        }

        $this->model->update((int)$id, $result['value']);

        FlashMessages::set('success', 'Tasca actualitzada correctament.');
        $this->redirect('/tasques');
    }

    /**
     * Elimina una tasca (404 si l'id no és vàlid o no existeix).
     */
    public function delete(string $id): void
    {
        $tasca = $this->findOr404($id);
        if ($tasca === null) {
            return;
        }

        $this->model->delete((int)$id);

        FlashMessages::set('success', 'Tasca eliminada correctament.');
        $this->redirect('/tasques');
    }

    /**
     * Valida l'id i busca la tasca. Si falla mostra la 404 i retorna null.
     */
    private function findOr404(string $id): ?array
    {
        if (!Validator::validateId($id)) {
            (new HomeController())->notFound();
            return null;
        }

        $tasca = $this->model->find((int)$id);

        if ($tasca === null) {
            (new HomeController())->notFound();
            return null;
        }

        return $tasca;
    }

    /**
     * Redirigeix a una ruta de l'aplicació (respecta el basePath) i acaba.
     */
    private function redirect(string $path): void
    {
        header('Location: ' . Router::url($path));
        exit;
    }
}
