<?php
namespace App\Models;
use App\Core\Db;

class Speciality {
    function all() {
        return Db::get()->query("SELECT * FROM specialities ORDER BY id")->fetchAll();
    }
}
