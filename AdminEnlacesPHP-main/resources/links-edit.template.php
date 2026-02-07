<?php require __DIR__ . '/partials/header.php'; ?>

<?php if (empty($link)) { http_response_code(404); exit('Enlace no encontrado.'); } ?>
<?php $linkArr = (array) $link; ?>

<div class="border-b border-gray-200 pb-8 mb-8">
    <h2 class="text-4xl font-semibold text-gray-900 sm:text-5xl text-center">Editar enlace</h2>
</div>

<div class="w-full max-w-xl mx-auto">
    <form method="POST" action="/links/update">
        <input type="hidden" name="id" value="<?= htmlspecialchars($linkArr['id'] ?? '') ?>">

        <div class="mb-4">
            <label for="title" class="text-sm font-semibold text-gray-900">Título</label>
            <div class="mt-2">
                <input type="text" id="title" name="title"
                    class="w-full outline-1 outline-gray-300 rounded-md px-3 py-2 text-gray-900 focus:ring-2 focus:ring-indigo-500"
                    value="<?= htmlspecialchars($_POST['title'] ?? $linkArr['title'] ?? '') ?>">
            </div>
        </div>

        <div class="mb-4">
            <label for="url" class="text-sm font-semibold text-gray-900">Url</label>
            <div class="mt-2">
                <input type="text" id="url" name="url"
                    class="w-full outline-1 outline-gray-300 rounded-md px-3 py-2 text-gray-900 focus:ring-2 focus:ring-indigo-500"
                    value="<?= htmlspecialchars($_POST['url'] ?? $linkArr['url'] ?? '') ?>">
            </div>
        </div>

        <div class="mb-4">
            <label for="description" class="text-sm font-semibold text-gray-900">Descripción</label>
            <div class="mt-2">
                <textarea id="description" name="description" rows="2"
                    class="w-full outline-1 outline-gray-300 rounded-md px-4 py-2 text-gray-900 focus:ring-2 focus:ring-indigo-500"><?= htmlspecialchars($_POST['description'] ?? $linkArr['description'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit"
                class="w-full rounded-md bg-indigo-600 hover:bg-indigo-500 text-white px-3 py-2 text-center text-sm font-semibold transition-colors">
                Actualizar &rarr;
            </button>
        </div>
    </form>

    <?php if (!empty($errors)): ?>
        <div class="mt-6 p-4 bg-red-50 rounded-md">
            <ul class="text-red-600">
                <?php foreach ($errors as $error): ?>
                    <li class="text-xs font-medium">&bull; <?= htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
