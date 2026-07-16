<?php
namespace App\Controllers;
use App\Models\User;

class Auth {
    function register() {
        header('Content-Type: application/json');
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 4) {
            echo json_encode(['status' => 'error', 'msg' => 'Bad email or short password']);
            return;
        }
        $u = new User();
        if ($u->findByEmail($email)) {
            echo json_encode(['status' => 'error', 'msg' => 'Email already used']);
            return;
        }
        $u->add($email, $pass);
        echo json_encode(['status' => 'ok', 'msg' => 'Registered, now log in']);
    }

    function login() {
        header('Content-Type: application/json');
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';
        $row = (new User())->findByEmail($email);
        if ($row && password_verify($pass, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = $row['id'];
            $_SESSION['email'] = $row['email'];
            echo json_encode(['status' => 'ok', 'email' => $email]);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'Wrong email or password']);
        }
    }

    function logout() {
        header('Content-Type: application/json');
        session_unset();
        session_destroy();
        echo json_encode(['status' => 'ok']);
    }

    function check() {
        header('Content-Type: application/json');
        if (isset($_SESSION['uid'])) {
            echo json_encode(['status' => 'ok', 'email' => $_SESSION['email']]);
        } else {
            echo json_encode(['status' => 'guest']);
        }
    }

    function forgot() {
        header('Content-Type: application/json');
        $email = trim($_POST['email'] ?? '');
        $u = new User();
        if (!$u->findByEmail($email)) {
            echo json_encode(['status' => 'error', 'msg' => 'Email not found']);
            return;
        }
        $token = md5(uniqid('', true));
        $u->saveToken($email, $token);
        $dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $link = 'http://' . $_SERVER['HTTP_HOST'] . $dir . '/?route=reset&token=' . $token;
        $headers = "From: Hungry People <no-reply@hungrypeople.com>\r\nContent-Type: text/plain; charset=utf-8";
        @mail($email, 'Password reset', 'Follow this link to set a new password: ' . $link, $headers);
        echo json_encode(['status' => 'ok', 'msg' => 'Check your email for the reset link']);
    }

    function reset() {
        header('Content-Type: application/json');
        $token = $_POST['token'] ?? '';
        $pass = $_POST['password'] ?? '';
        if (strlen($pass) < 4) {
            echo json_encode(['status' => 'error', 'msg' => 'Password is too short']);
            return;
        }
        $u = new User();
        $row = $u->findByToken($token);
        if (!$row) {
            echo json_encode(['status' => 'error', 'msg' => 'Link is not valid']);
            return;
        }
        $u->changePassword($row['id'], $pass);
        echo json_encode(['status' => 'ok', 'msg' => 'Password changed']);
    }
}
