   <?php require __DIR__ . '/partials/header.php'; ?>

   <div class="border-b border-gray-200 pb-8 mb-8">
      <h2 class="text-4xl font-semibold text-gray-900 sm:text-5xl">Enlaces</h2>
      <p class="text-sm text-gray-600 mt-2"><a href="/links/create" class="text-indigo-600">Crear enlace &rarr;</a></p>
   </div>

   <div class="w-full">
      <table class="w-full table-auto border-collapse">
         <thead>
            <tr class="bg-gray-100 text-left">
               <th class="px-4 py-2">ID</th>
               <th class="px-4 py-2">Título</th>
               <th class="px-4 py-2">URL</th>
               <th class="px-4 py-2">Descripción</th>
               <th class="px-4 py-2">Acciones</th>
            </tr>
         </thead>
         <tbody>
            <?php foreach (($links ?? []) as $link): ?>
               <tr class="border-t">
                  <td class="px-4 py-2"><?= htmlspecialchars($link->id) ?></td>
                  <td class="px-4 py-2"><?= htmlspecialchars($link->title) ?></td>
                  <td class="px-4 py-2"><a href="<?= htmlspecialchars($link->url) ?>" target="_blank" rel="noopener" class="text-blue-600 hover:underline"><?= htmlspecialchars($link->url) ?></a></td>
                  <td class="px-4 py-2"><?= htmlspecialchars($link->description) ?></td>
                  <td class="px-4 py-2">
                     <a href="/links/edit?id=<?= urlencode($link->id) ?>" class="text-indigo-600 mr-2">Editar</a>

                     <form action="/links/delete" method="POST" style="display:inline">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($link->id) ?>">
                        <button type="submit" class="text-red-600" onclick="return confirm('¿Estás seguro de que deseas eliminar este enlace?')">Eliminar</button>
                     </form>
                  </td>
               </tr>
            <?php endforeach; ?>
         </tbody>
      </table>
   </div>

   <?php require __DIR__ . '/partials/footer.php'; ?>