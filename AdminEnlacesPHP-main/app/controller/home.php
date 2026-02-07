<?php
$title = "Posts";

// Usamos ->get() para obtener un array con todos los resultados
$posts = $db->query('SELECT * FROM posts ORDER BY id DESC LIMIT 6')->get();

require __DIR__ . '/../../resources/home.template.php';