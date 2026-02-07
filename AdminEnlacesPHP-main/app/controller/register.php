<?php
require __DIR__ . '/../Controllers/UserController.php';

$controller = new App\Controllers\UserController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->store();
} else {
    // For non-POST, just redirect back to about
    header('Location: /about');
    exit;
}
