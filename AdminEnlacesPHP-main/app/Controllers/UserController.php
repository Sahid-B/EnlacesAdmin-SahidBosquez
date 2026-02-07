<?php
namespace App\Controllers;

use Framework\Validator;
use Framework\SessionManager;

class UserController
{
    /**
     * Guarda un nuevo usuario en la base de datos.
     */
    public function store()
    {
        $validator = Validator::make($_POST, [
            'name' => 'required|min:3|max:255',
            'email' => 'required|min:3|max:255',
            'password' => 'required|min:6'
        ]);

        $validator->validate();

        $name = $_POST['name'];
        $email = $_POST['email'];

        // Confirmación de contraseña
        $password = $_POST['password'];
        $passwordConfirm = $_POST['password_confirmation'] ?? null;
        if ($passwordConfirm === null || $password !== $passwordConfirm) {
            SessionManager::flash('errors', ['password' => ['La confirmación de contraseña no coincide.']]);
            SessionManager::flash('old', $_POST);
            return redirect('/about');
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            db()->query('INSERT INTO users (name, email, password) VALUES (:name, :email, :password)', [
                'name' => $name,
                'email' => $email,
                'password' => $passwordHash,
            ]);

            SessionManager::flash('alert', 'Usuario registrado correctamente.');
            return redirect('/dashboard');
        } catch (\PDOException $e) {
            // Duplicate email
            if ($e->getCode() === '23000' || stripos($e->getMessage(), 'Duplicate entry') !== false) {
                SessionManager::flash('errors', ['email' => ['El email ya está registrado.']]);
                SessionManager::flash('old', $_POST);
                return redirect('/about');
            }

            throw $e;
        }
    }
}
