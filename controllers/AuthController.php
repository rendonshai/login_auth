<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private $userModel;

    public function __construct($conn)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->userModel = new User($conn);
    }

    public function login($email, $password)
    {
        $result = $this->userModel->login($email, $password);

        if (is_array($result)) {
            session_regenerate_id(true);
            $_SESSION['email'] = $result['email'];
            $_SESSION['name']  = $result['email'];
            $_SESSION['login_type'] = 'email';

            header("Location: index.php?action=home");
            exit();
        }

        return $result;
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        header("Location: index.php?action=login");
        exit();
    }

    public function googleLogin()
    {
        require __DIR__ . '/../config/google.php';

        if (!isset($_GET['code'])) {
            header('Location: ' . $googleClient->createAuthUrl());
            exit();
        }

        $token = $googleClient->fetchAccessTokenWithAuthCode($_GET['code']);

        if (isset($token['error'])) {
            die('Google Authentication Failed');
        }

        $googleClient->setAccessToken($token['access_token']);

        $oauth2 = new \Google\Service\Oauth2($googleClient);
        $userInfo = $oauth2->userinfo->get();

        session_regenerate_id(true);

        $_SESSION['email'] = $userInfo->email;
        $_SESSION['name']  = $userInfo->name;
        $_SESSION['login_type'] = 'google';

        header("Location: index.php?action=home");
        exit();
    }
}