<?php
namespace App\Controllers;

use Framework\Validator;
use Framework\SessionManager;

class LinkController
{
    public function edit($id)
    {
        $link = db()->query('SELECT * FROM links WHERE id = :id', ['id' => $id])->firstOrFail();

        return view('links-edit.template', [
            'link' => $link
        ]);
    }

    public function update()
    {
        $validator = Validator::make($_POST, [
            'id' => 'required|numeric',
            'title' => 'required|min:3|max:255',
            'url' => 'required|min:3|max:100',
        ]);

        $validator->validate();

        db()->query(
            'UPDATE links SET title = :title, url = :url, description = :description WHERE id = :id',
            [
                'id' => $_POST['id'],
                'title' => $_POST['title'],
                'url' => $_POST['url'],
                'description' => $_POST['description'] ?? null,
            ]
        );

        SessionManager::flash('alert', 'Enlace actualizado correctamente.');

        return redirect('/links/edit?id=' . urlencode($_POST['id']));
    }

    public function destroy()
    {
        $validator = Validator::make($_POST, ['id' => 'required|numeric']);
        $validator->validate();

        db()->query('DELETE FROM links WHERE id = :id', ['id' => $_POST['id']]);

        SessionManager::flash('alert', 'Enlace eliminado correctamente.');

        return redirect('/links');
    }
}
