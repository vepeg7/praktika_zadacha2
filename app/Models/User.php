<?php
namespace App\Models;
use App\Core\Db;

class User {
    function findByEmail($email) {
        $s = Db::get()->prepare("SELECT * FROM users WHERE email = ?");
        $s->execute([$email]);
        return $s->fetch();
    }

    function add($email, $pass) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $s = Db::get()->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        return $s->execute([$email, $hash]);
    }

    function saveToken($email, $token) {
        $s = Db::get()->prepare("UPDATE users SET reset_token = ? WHERE email = ?");
        return $s->execute([$token, $email]);
    }

    function findByToken($token) {
        $s = Db::get()->prepare("SELECT * FROM users WHERE reset_token = ?");
        $s->execute([$token]);
        return $s->fetch();
    }

    function changePassword($id, $pass) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $s = Db::get()->prepare("UPDATE users SET password = ?, reset_token = NULL WHERE id = ?");
        return $s->execute([$hash, $id]);
    }
}
