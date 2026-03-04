<?php

require_once 'config/db.php';
require_once 'controllers/AuthController.php';

$auth = new AuthController($conn);

$action = $_GET['action'] ?? 'login';

switch ($action) {

    case 'login':
        include 'views/login.php';
        break;

    case 'home':
        include 'views/home.php';
        break;

    case 'logout':
        $auth->logout();
        break;

    case 'googleLogin':
        $auth->googleLogin();
        break;

    case 'emailLogin':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->login($_POST['email'], $_POST['password']);
        }
        break;

    default:
        include 'views/login.php';
}