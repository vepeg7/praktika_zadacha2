<?php
namespace App\Models;
use App\Core\Db;

class MenuItem {
    function onMain() {
        return Db::get()->query("SELECT * FROM menu WHERE on_main = 1 ORDER BY id LIMIT 21")->fetchAll();
    }

    function byCategory($cat) {
        $s = Db::get()->prepare("SELECT * FROM menu WHERE category = ? ORDER BY id");
        $s->execute([$cat]);
        return $s->fetchAll();
    }
}
