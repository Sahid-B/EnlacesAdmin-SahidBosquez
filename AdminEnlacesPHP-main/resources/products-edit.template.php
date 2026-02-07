<?php require __DIR__ . '/partials/header.php'; ?>

<div class="border-b border-gray-200 pb-8 mb-8">
    <h2 class="text-4xl font-semibold text-gray-900 sm:text-5xl text-center">Editar Producto</h2>
</div>

<div class="w-full max-w-xl mx-auto">
    <form method="POST" action="/products/update">
        <input type="hidden" name="id" value="<?= htmlspecialchars($product->id) ?>">

        <div class="mb-4">
            <label for="name" class="text-sm font-semibold text-gray-900">Nombre</label>
            <div class="mt-2">
                <input type="text" id="name" name="name" class="w-full outline-1 outline-gray-300 rounded-md px-3 py-2"
                    value="<?= htmlspecialchars($_POST['name'] ?? $product->name) ?>">
            </div>
        </div>

        <div class="mb-4">
            <label for="price" class="text-sm font-semibold text-gray-900">Precio</label>
            <div class="mt-2">
                <input type="text" id="price" name="price" class="w-full outline-1 outline-gray-300 rounded-md px-3 py-2"
                    value="<?= htmlspecialchars($_POST['price'] ?? $product->price) ?>">
            </div>
        </div>

        <div class="mb-4">
            <label for="sku" class="text-sm font-semibold text-gray-900">SKU</label>
            <div class="mt-2">
                <input type="text" id="sku" name="sku" class="w-full outline-1 outline-gray-300 rounded-md px-3 py-2"
                    value="<?= htmlspecialchars($_POST['sku'] ?? $product->sku) ?>">
            </div>
        </div>

        <div class="mb-4">
            <label for="description" class="text-sm font-semibold text-gray-900">Descripción</label>
            <div class="mt-2">
                <textarea id="description" name="description" rows="3" class="w-full outline-1 outline-gray-300 rounded-md px-4 py-2"><?= htmlspecialchars($_POST['description'] ?? $product->description) ?></textarea>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="w-full rounded-md bg-indigo-600 hover:bg-indigo-500 text-white px-3 py-2">Actualizar &rarr;</button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
