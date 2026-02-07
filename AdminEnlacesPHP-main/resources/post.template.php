   <?php
   require __DIR__ . '/partials/header.php';
   ?>

   <div class="border-b border-gray-200 pb-8 mb-8">
      <!-- Título del post -->
      <h1 class="text-4xl font-semibold text-gray-900 sm:text-5xl">
         <?= htmlspecialchars($post['titulo'], ENT_QUOTES, 'UTF-8') ?>
      </h1>

      <!-- Información del autor/fecha: usamos la función formatear_info_autor definida en el controlador -->
      <p class="text-sm text-gray-600 mt-2">
         <?= htmlspecialchars(formatear_info_autor($post), ENT_QUOTES, 'UTF-8') ?>
      </p>

      <!-- Contenido d el post -->
      <div class="mt-6">
         <p class="text-lg text-gray-700 leading-relaxed">
            <?= nl2br(htmlspecialchars($post['contenido'], ENT_QUOTES, 'UTF-8')) ?>
         </p>
      </div>

      <!-- Metadatos: conteo de palabras y tags -->
      <div class="mt-6">
         <p class="text-sm text-gray-600">Número de palabras: <?= contar_palabras($post['contenido']); ?></p>

         <div class="mt-3">
            <!-- Renderizamos las etiquetas usando la función renderizar_tags_html -->
            <?= renderizar_tags_html($post['tags']); ?>
         </div>
      </div>

   </div>

   <?php
   require __DIR__ . '/partials/footer.php';
   ?>