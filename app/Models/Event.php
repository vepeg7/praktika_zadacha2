<?php
namespace App\Models;
use App\Core\Db;

class Event {
    function all() {
        return Db::get()->query("SELECT * FROM events ORDER BY id")->fetchAll();
    }
}
