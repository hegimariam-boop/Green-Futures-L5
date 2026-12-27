<?php

// Access the existing session
session_start();

// Check the request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Allow: POST');

    http_response_code(405);

    exit('Please use the Log Out button.');

}

// Receive the security token
$token = $_POST['token'] ?? '';

// Verify the security token
if (
    !isset($_SESSION['logout_token']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['logout_token'], $token)
) {

    http_response_code(403);

    exit('Invalid logout request. Please try again.');

}

// Clear all session variables
$_SESSION = [];

// Remove the session cookie
if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 3600,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );

}

// Destroy the session
session_destroy();

// Redirect to the login page
header('Location: login.html', true, 303);

exit;