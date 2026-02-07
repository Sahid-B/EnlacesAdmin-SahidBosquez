<?php
require __DIR__ . '/../Controllers/DashboardController.php';

$controller = new App\Controllers\DashboardController();

// Este script sigue la convención de los demás en app/controller/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->index();
} else {
    $controller->index();
}
