<?php
require __DIR__ . '/../Controllers/ProductController.php';

$controller = new App\Controllers\ProductController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->store();
} else {
    $controller->index();
}
