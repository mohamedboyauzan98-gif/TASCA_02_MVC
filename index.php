<?php

/**
 * Punt d'entrada (front controller) de l'aplicació.
 * Defineix les rutes i executa el Router.
 */

session_start();

require_once __DIR__ . '/Router.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/TaskController.php';

$router = new Router();

$home = new HomeController();
$tasks = new TaskController();

// Rutes fixes
$router->get('/', [$home, 'index']);
$router->get('/tasques', [$tasks, 'index']);
$router->get('/tasques/create', [$tasks, 'create']);
$router->post('/tasques', [$tasks, 'store']);

// Rutes dinàmiques
$router->get('/tasques/{id}/edit', [$tasks, 'edit']);
$router->post('/tasques/{id}', [$tasks, 'update']);
$router->post('/tasques/{id}/delete', [$tasks, 'delete']);

// Executar el router
$router->dispatch();
