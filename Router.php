<?php

/**
 * Router personalitzat.
 *
 * Registra rutes GET i POST (fixes i dinàmiques amb {parametres}),
 * calcula automàticament la carpeta base (basePath) on està instal·lada
 * l'aplicació i executa el controlador corresponent.
 */
class Router
{
    /** @var array Rutes registrades: $routes[MÈTODE][ruta] = callback */
    private array $routes = [];

    /**
     * Registra una ruta GET.
     */
    public function get(string $path, callable $callback): void
    {
        $this->routes['GET'][$path] = $callback;
    }

    /**
     * Registra una ruta POST.
     */
    public function post(string $path, callable $callback): void
    {
        $this->routes['POST'][$path] = $callback;
    }

    /**
     * Calcula la carpeta base de l'aplicació a partir de SCRIPT_NAME.
     * Ex: /TASCA_02_MVC/index.php -> "/TASCA_02_MVC"; a l'arrel -> "".
     */
    public static function getBasePath(): string
    {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));

        return ($dir === '/' || $dir === '.') ? '' : rtrim($dir, '/');
    }

    /**
     * Genera una URL absoluta (dins del servidor) afegint el basePath.
     */
    public static function url(string $path = ''): string
    {
        return self::getBasePath() . '/' . ltrim($path, '/');
    }

    /**
     * Executa la ruta que correspon a la petició actual.
     * Primer les rutes fixes i després les dinàmiques; si cap coincideix, 404.
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

        // Treure el basePath de la URI perquè funcioni a qualsevol carpeta
        $base = self::getBasePath();
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }

        $path = '/' . trim($uri, '/');

        // 1. Rutes fixes (sense parametres)
        if (isset($this->routes[$method][$path])) {
            call_user_func($this->routes[$method][$path]);
            return;
        }

        // 2. Rutes dinàmiques (amb {parametres})
        foreach ($this->routes[$method] ?? [] as $route => $callback) {
            if (strpos($route, '{') === false) {
                continue;
            }

            $pattern = preg_replace('/\{[a-zA-Z_]+\}/', '([^/]+)', $route);

            if (preg_match('#^' . $pattern . '$#', $path, $matches)) {
                array_shift($matches);
                call_user_func_array($callback, $matches);
                return;
            }
        }

        // 3. Ruta no trobada
        (new HomeController())->notFound();
    }
}
