<?php
namespace App\Controllers;
use App\Models\StaticBlock;
use App\Models\Speciality;
use App\Models\MenuItem;
use App\Models\Event;

class Content {
    function staticBlock($section) {
        if ($section == 'events') {
            echo json_encode((new Event())->all());
            return;
        }
        echo json_encode((new StaticBlock())->getByBlock($section));
    }

    function specialities() {
        echo json_encode((new Speciality())->all());
    }

    function menu() {
        echo json_encode((new MenuItem())->onMain());
    }

    function menuByCategory($category) {
        echo json_encode((new MenuItem())->byCategory($category));
    }
}
