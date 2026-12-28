<?php

session_start();

// Check whether the visitor is logged in
if (!isset($_SESSION['visitor_id'])) {

    header('Location: login.html', true, 303);

    exit;

}

// Check the request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Allow: POST');

    http_response_code(405);

    exit('Please use the Delete Account form.');

}

// Receive the deletion security token
$token = $_POST['delete_token'] ?? '';

// Verify the security token
if (
    !isset($_SESSION['delete_token']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['delete_token'], $token)
) {

    http_response_code(403);

    exit('Please reopen your account page and try again.');

}

// Return to the account page if deletion fails
function deleteFailed(string $message): void {

    $_SESSION['account_message'] = $message;

    header('Location: account.php', true, 303);

    exit;

}

// Check the confirmation checkbox
if (($_POST['confirm_delete'] ?? '') !== 'yes') {

    deleteFailed(
        'Please confirm that you want to delete your account.'
    );

}

// Receive the current password
$password = $_POST['current_password'] ?? '';

// Validate the password field
if (!is_string($password) || $password === '') {

    deleteFailed('Please enter your current password.');

}

// Retrieve the logged-in visitor's ID
$visitorId = $_SESSION['visitor_id'];

try {

    // Connect to the database
    require __DIR__ . '/db.php';

    // Retrieve the stored password hash
    $find = $db->prepare(
        'SELECT password_hash
         FROM visitors
         WHERE id = :id'
    );

    $find->execute([
        'id' => $visitorId
    ]);

    $hash = $find->fetchColumn();

    // Verify the visitor's password
    if (
        $hash === false ||
        !password_verify($password, $hash)
    ) {

        deleteFailed(
            'Incorrect password or account unavailable.'
        );

    }

    // Delete the authenticated visitor
    $delete = $db->prepare(
        'DELETE FROM visitors
         WHERE id = :id
         AND password_hash = :hash'
    );

    $delete->execute([
        'id' => $visitorId,
        'hash' => $hash
    ]);

    // Check whether deletion succeeded
    if ($delete->rowCount() !== 1) {

        deleteFailed(
            'The account has changed. Please try again.'
        );

    }

} catch (PDOException $error) {

    // Handle database errors
    error_log($error->getMessage());

    deleteFailed(
        'Unable to delete the account. Please try again.'
    );

}

// Clear the session variables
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

// Redirect to the home page
header('Location: index.php', true, 303);

exit;