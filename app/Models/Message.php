<?php
namespace App\Models;
use App\Core\Db;

class Message {
    function add($d) {
        $sql = "INSERT INTO contacts (name,email,phone,message,created_at) VALUES (?,?,?,?,NOW())";
        $s = Db::get()->prepare($sql);
        return $s->execute([$d['name'], $d['email'], $d['phone'], $d['message']]);
    }
}
