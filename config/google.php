<?php

require_once __DIR__ . '/../vendor/autoload.php';

$googleClient = new Google_Client();
$googleClient->setClientId('796663555669-b08bsf5b7v2hkpc8b1068jarupspgcoj.apps.googleusercontent.com');
$googleClient->setClientSecret('your_');
$googleClient->setRedirectUri('http://localhost/php-email-auth/index.php?action=googleLogin');

$googleClient->addScope('email');
$googleClient->addScope('profile');