<?php require __DIR__ . '/partials/header.php'; ?>

<div class="border-b border-gray-200 pb-8 mb-8">
    <h2 class="text-4xl font-semibold text-gray-900 sm:text-5xl">Productos</h2>
    <p class="text-sm text-gray-600 mt-2"><a href="/products/create" class="text-indigo-600">Crear producto &rarr;</a></p>
</div>

<div class="w-full">
    <table class="w-full table-auto border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Nombre</th>
                <th class="px-4 py-2">Precio</th>
                <th class="px-4 py-2">SKU</th>
                <th class="px-4 py-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr class="border-t">
                    <td class="px-4 py-2"><?= htmlspecialchars($product->id) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($product->name) ?></td>
                    <td class="px-4 py-2">$<?= htmlspecialchars($product->price) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($product->sku) ?></td>
                    <td class="px-4 py-2">
                        <a href="/products/edit?id=<?= urlencode($product->id) ?>" class="text-indigo-600 mr-2">Editar</a>

                        <form action="/products/destroy" method="POST" style="display:inline">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($product->id) ?>">
                            <button type="submit" class="text-red-600" onclick="return confirm('¿Eliminar este producto?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
