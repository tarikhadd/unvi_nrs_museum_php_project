<?php

namespace App\Core;

use App\Models\User;

class Auth
{

    public static function register($name, $email, $password, $confirm)
    {
        $errors = [];

        if (trim($name) === '')
            $errors[] = 'Ime je obavezno.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            $errors[] = 'Email nije ispravan.';
        if (strlen($password) < 8)
            $errors[] = 'Lozinka mora imati najmanje 8 znakova.';
        if ($password !== $confirm)
            $errors[] = 'Lozinke se ne podudaraju.';

        if ($errors) {
            return $errors;
        }

        try {
            if (User::findByEmail($email)) {
                return ['Nalog s tim emailom već postoji.'];
            }

            $id = User::create(trim($name), $email, $password);
            self::login($id, trim($name), 'user');
        } catch (\PDOException $e) {
            error_log($e->getMessage());

            if ($e->getCode() === '23000') {
                return ['Nalog s tim emailom već postoji.'];
            }
            return ['Registracija trenutno nije moguća. Pokušajte kasnije.'];
        }

        return [];
    }

    public static function login($id, $name, $role)
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $name;
        $_SESSION['role'] = $role;
    }


    public static function attemptToLogin($email, $password)
    {
        try {
            $user = User::findByEmail($email);
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            return ['Prijava trenutno nije moguća. Pokušajte kasnije.'];
        }

        if (!$user || !password_verify($password, $user['password'])) {
            return ['Pogrešan email ili lozinka.'];
        }

        self::login($user['id'], $user['name'], $user['role']);
        return [];
    }

    public static function logout()
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin()
    {
        return ($_SESSION['role'] ?? null) === 'admin';
    }
}