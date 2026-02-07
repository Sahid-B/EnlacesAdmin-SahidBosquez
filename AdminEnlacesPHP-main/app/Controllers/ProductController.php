<?php
namespace App\Controllers;

use Framework\Validator;
use Framework\SessionManager;

class ProductController
{
    /**
     * Muestra la lista de todos los productos.
     */
    public function index()
    {
        $products = db()->query('SELECT * FROM products ORDER BY id DESC')->get();

        return view('products.template', [
            'products' => $products
        ]);
    }

    /**
     * Muestra el formulario para crear un nuevo producto.
     */
    public function create()
    {
        return view('products-create.template');
    }

    /**
     * Guarda un nuevo producto en la base de datos.
     */
    public function store()
    {
        $validator = Validator::make($_POST, [
            'name' => 'required|min:3|max:255',
            'price' => 'required|numeric',
            'sku' => 'required|min:3|max:100',
        ]);

        // La validación se encarga de redirigir si falla.
        $validator->validate();

        try {
            db()->query('INSERT INTO products(name, description, price, sku) VALUES(:name, :description, :price, :sku)', [
                'name' => $_POST['name'],
                'description' => $_POST['description'] ?? null,
                'price' => $_POST['price'],
                'sku' => $_POST['sku'],
            ]);

            SessionManager::flash('alert', 'Producto creado correctamente.');

            return redirect('/products');
        } catch (\PDOException $e) {
            // Duplicate entry (unique constraint) -> show friendly message
            if ($e->getCode() === '23000' || stripos($e->getMessage(), 'Duplicate entry') !== false) {
                SessionManager::flash('errors', ['sku' => ['El SKU ya existe.']]);
                SessionManager::flash('old', $_POST);
                $back = $_SERVER['HTTP_REFERER'] ?? '/products/create';
                return redirect($back);
            }

            // Re-throw other database errors
            throw $e;
        }
    }

    /**
     * Muestra el formulario para editar un producto existente.
     */
    public function edit($id)
    {
        $product = db()->query('SELECT * FROM products WHERE id = :id', ['id' => $id])->firstOrFail();

        return view('products-edit.template', [
            'product' => $product
        ]);
    }

    /**
     * Actualiza un producto en la base de datos.
     */
    public function update()
    {
        $validator = Validator::make($_POST, [
            'id' => 'required|numeric',
            'name' => 'required|min:3|max:255',
            'price' => 'required|numeric',
            'sku' => 'required|min:3|max:100',
        ]);

        $validator->validate();

        db()->query(
            'UPDATE products SET name = :name, description = :description, price = :price, sku = :sku WHERE id = :id',
            [
                'id' => $_POST['id'],
                'name' => $_POST['name'],
                'description' => $_POST['description'] ?? null,
                'price' => $_POST['price'],
                'sku' => $_POST['sku'],
            ]
        );

        SessionManager::flash('alert', 'Producto actualizado correctamente.');

        return redirect('/products/edit?id=' . $_POST['id']);
    }

    /**
     * Elimina un producto de la base de datos.
     */
    public function destroy()
    {
        $validator = Validator::make($_POST, ['id' => 'required|numeric']);
        $validator->validate();

        db()->query('DELETE FROM products WHERE id = :id', ['id' => $_POST['id']]);

        SessionManager::flash('alert', 'Producto eliminado correctamente.');

        return redirect('/products');
    }
}
