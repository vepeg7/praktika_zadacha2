<?php
namespace App\Models;
use App\Core\Db;

class StaticBlock {
    function getByBlock($block) {
        $s = Db::get()->prepare("SELECT * FROM static WHERE block = ?");
        $s->execute([$block]);
        return $s->fetch();
    }
}
