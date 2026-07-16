<?php
namespace App\Controllers;
use App\Models\Booking;
use App\Models\Message;

class Form {
    function booking() {
        header('Content-Type: application/json');
        $d = [
            'name'   => trim($_POST['name'] ?? ''),
            'email'  => trim($_POST['email'] ?? ''),
            'phone'  => trim($_POST['phone'] ?? ''),
            'people' => (int)($_POST['people'] ?? 0),
            'date'   => $_POST['date'] ?? '',
            'time'   => $_POST['time'] ?? ''
        ];
        if ($d['name'] == '' || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['status' => 'error', 'msg' => 'Fill name and email']);
            return;
        }
        (new Booking())->add($d);
        $cfg = require __DIR__ . '/../../config.php';
        $body = "New table booking\nName: " . $d['name'] . "\nEmail: " . $d['email'] . "\nPhone: " . $d['phone'] . "\nPeople: " . $d['people'] . "\nWhen: " . $d['date'] . " " . $d['time'];
        @mail($cfg['mail'], 'New table booking', $body, "From: Hungry People <no-reply@hungrypeople.com>\r\nContent-Type: text/plain; charset=utf-8");
        echo json_encode(['status' => 'ok', 'msg' => 'Booking sent, we will call you']);
    }

    function contact() {
        header('Content-Type: application/json');
        $d = [
            'name'    => trim($_POST['name'] ?? ''),
            'email'   => trim($_POST['email'] ?? ''),
            'phone'   => trim($_POST['phone'] ?? ''),
            'message' => trim($_POST['message'] ?? '')
        ];
        if ($d['name'] == '' || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['status' => 'error', 'msg' => 'Fill name and email']);
            return;
        }
        (new Message())->add($d);
        $cfg = require __DIR__ . '/../../config.php';
        $body = "Message from " . $d['name'] . " (" . $d['email'] . "):\n" . $d['message'];
        @mail($cfg['mail'], 'New contact message', $body, "From: Hungry People <no-reply@hungrypeople.com>\r\nContent-Type: text/plain; charset=utf-8");
        echo json_encode(['status' => 'ok', 'msg' => 'Message sent']);
    }
}
