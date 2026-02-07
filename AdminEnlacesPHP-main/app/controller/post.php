<?php
$title = "Publicación";

// Definimos un arreglo asociativo que representa un artículo de blog.
// Este arreglo contiene 'titulo', 'autor', 'fecha', 'contenido' y 'tags'.
// El campo 'contenido' tiene al menos 50 palabras.
$post = [
    'titulo' => 'El Poder de PHP en el Desarrollo Web Moderno',
    'autor' => 'Ana García',
    'fecha' => '2026-03-15',
    'contenido' => "PHP ha sido durante mucho tiempo un pilar del desarrollo web. Su flexibilidad,
    amplia adopción y un ecosistema maduro de librerías y frameworks lo hacen ideal para
    construir desde sitios simples hasta aplicaciones empresariales complejas. En los últimos
    años, PHP ha mejorado su rendimiento y sus capacidades modernas, integrando mejores
    prácticas y herramientas que facilitan el desarrollo, las pruebas y el despliegue.",
    'tags' => ['PHP', 'Backend', 'Servidores', 'Desarrollo Web']
];

// Funciones personalizadas para procesar y formatear partes del post.

/**
 * formatear_info_autor
 * Devuelve un string con el formato: "Publicado por [autor] el [fecha]".
 */
function formatear_info_autor(array $postData): string
{
    $autor = $postData['autor'] ?? 'Autor desconocido';
    $fecha = $postData['fecha'] ?? 'Fecha desconocida';
    return "Publicado por {$autor} el {$fecha}";
}

/**
 * renderizar_tags_html
 * Recibe un arreglo de tags y devuelve un string con spans HTML para cada etiqueta.
 */
function renderizar_tags_html(array $tags): string
{
    $html = '';
    foreach ($tags as $tag) {
        $safe = htmlspecialchars($tag, ENT_QUOTES, 'UTF-8');
        $html .= "<span class=\"tag inline-block bg-gray-200 rounded px-2 py-1 mr-2 text-sm\">{$safe}</span>";
    }
    return $html;
}

/**
 * contar_palabras
 * Cuenta el número de palabras en un texto usando una expresión regular Unicode.
 */
function contar_palabras(string $texto): int
{
    if (trim($texto) === '') {
        return 0;
    }
    preg_match_all('/\p{L}+/u', $texto, $matches);
    return count($matches[0]);
}

// Pasamos $post y las funciones a la vista mediante require.
require __DIR__ . '/../../resources/post.template.php';