<?php

namespace App\Models;

use App\Core\Database;

class User
{
    public static function findByEmail($email)
    {
        $stmt = Database::connect()->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);

        return $stmt->fetch();
    }

    public static function create($name, $email, $password)
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO users (name, email, password) VALUES (?, ?, ?)'
        );
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);

        return Database::connect()->lastInsertId();
    }
}