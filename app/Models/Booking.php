<?php
namespace App\Models;
use App\Core\Db;

class Booking {
    function add($d) {
        $sql = "INSERT INTO bookings (name,email,phone,people,date,time,created_at) VALUES (?,?,?,?,?,?,NOW())";
        $s = Db::get()->prepare($sql);
        return $s->execute([$d['name'], $d['email'], $d['phone'], $d['people'], $d['date'], $d['time']]);
    }
}
