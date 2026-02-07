<?php
require __DIR__ . '/../Controllers/ProductController.php';

$controller = new App\Controllers\ProductController();
$id = $_GET['id'] ?? null;
$controller->edit($id);
