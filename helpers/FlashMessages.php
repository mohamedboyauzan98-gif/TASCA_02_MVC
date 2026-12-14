<?php

/**
 * Missatges flash: es guarden a la sessió i es mostren una sola vegada.
 * Tipus admesos: success, error, warning, info (s'integren amb les
 * alertes de Bootstrap).
 */
class FlashMessages
{
    /** Correspondència entre tipus i classe d'alerta de Bootstrap. */
    private const TYPES = [
        'success' => 'success',
        'error'   => 'danger',
        'warning' => 'warning',
        'info'    => 'info',
    ];

    /**
     * Guarda un missatge a la sessió.
     */
    public static function set(string $type, string $message): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset(self::TYPES[$type])) {
            $type = 'info';
        }

        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    /**
     * Mostra els missatges guardats i els esborra de la sessió.
     */
    public static function display(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['flash'])) {
            return;
        }

        foreach ($_SESSION['flash'] as $flash) {
            $class = self::TYPES[$flash['type']];

            echo '<div class="alert alert-' . $class . ' alert-dismissible fade show" role="alert">';
            echo htmlspecialchars($flash['message']);
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            echo '</div>';
        }

        unset($_SESSION['flash']);
    }
}
