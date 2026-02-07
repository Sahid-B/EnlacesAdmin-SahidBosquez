<?php
require __DIR__ . '/../Controllers/LinkController.php';

$controller = new App\Controllers\LinkController();
$id = $_GET['id'] ?? null;
$controller->edit($id);
