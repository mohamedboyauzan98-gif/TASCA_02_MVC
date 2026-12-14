<?php

/**
 * Controlador de la pàgina principal i de la pàgina 404.
 */
class HomeController
{
    /**
     * Mostra la pàgina principal.
     */
    public function index(): void
    {
        require __DIR__ . '/../views/home/index.php';
    }

    /**
     * Mostra la pàgina 404 (ruta o tasca inexistent).
     */
    public function notFound(): void
    {
        http_response_code(404);
        require __DIR__ . '/../views/home/404.php';
    }
}
