<?php
return [
    '/' => 'app/controller/home.php',
    '/about' => 'app/controller/about.php',
    '/register' => 'app/controller/register.php',
    '/links' => 'app/controller/links.php',
    '/dashboard' => 'app/controller/dashboard.php',
    '/post' => 'app/controller/post.php',
    '/links/create' => 'app/controller/links-create.php',
    '/links/edit' => 'app/controller/links-edit.php',
    '/links/update' => 'app/controller/links-update.php',
    '/links/delete' => 'app/controller/links-destroy.php',

    // Productos
    '/products' => 'app/controller/products.php',
    '/products/create' => 'app/controller/products-create.php',
    // POST to /products is handled by app/controller/products.php (method dispatch)
    '/products/edit' => 'app/controller/products-edit.php',
    '/products/update' => 'app/controller/products-update.php',
    '/products/destroy' => 'app/controller/products-destroy.php',
];
