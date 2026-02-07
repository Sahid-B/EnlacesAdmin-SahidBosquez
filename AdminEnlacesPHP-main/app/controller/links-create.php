<?php
$title = "Registrar Proyectos";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') {
        $errors[] = 'El título es obligatorio.';
    }
    if ($url === '') {
        $errors[] = 'La URL es obligatoria.';
    }
    if ($description === '') {
        $errors[] = 'La descripción es obligatoria.';
    }

    if (empty($errors)) {
        // Usamos el helper db()->query con parámetros para evitar dependencias de PDO en este archivo
        db()->query(
            'INSERT INTO links (title, url, description) VALUES (:title, :url, :description)',
            [
                'title' => $title,
                'url' => $url,
                'description' => $description,
            ]
        );

        header('Location: /links');
        exit;
    }
}

require __DIR__ . '/../../resources/links-create.template.php';