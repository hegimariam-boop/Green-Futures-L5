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

    exit('Please use the account form.');

}

// Receive and verify the security token
$token = $_POST['update_token'] ?? '';

if (
    !isset($_SESSION['update_token']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['update_token'], $token)
) {


    http_response_code(403);

    exit('Please reopen your account page and try again.');

}

// Return to the account page with a message
function returnToAccount(string $message): void {

    $_SESSION['account_message'] = $message;

    header('Location: account.php', true, 303);

    exit;

}

// Read a submitted text field
function readField(string $name): string {

    $value = $_POST[$name] ?? '';

    return is_string($value) ? trim($value) : '';

}

// Receive updated visitor information
$firstName = readField('first_name');
$lastName = readField('last_name');
$email = readField('email');

// Check for empty fields
if ($firstName === '' || $lastName === '' || $email === '') {

    returnToAccount('Please fill in all three fields.');

}

// Validate name lengths
if (
    mb_strlen($firstName, 'UTF-8') > 100 ||
    mb_strlen($lastName, 'UTF-8') > 100
) {

    returnToAccount('Each name must be 100 characters or fewer.');

}

// Validate the email
if (
    strlen($email) > 254 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {

    returnToAccount('Please enter a valid email address.');

}

try {

    // Connect to the database
    require __DIR__ . '/db.php';

    // Prepare the update query
    $statement = $db->prepare(
        'UPDATE visitors
         SET first_name = :first_name,
             last_name = :last_name,
             email = :email
         WHERE id = :id'
    );

    // Execute the update
    $statement->execute([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
        'id' => $_SESSION['visitor_id']
    ]);

    // Check whether any information changed
    if ($statement->rowCount() === 0) {

        returnToAccount('No changes were needed.');

    }

    // Successful update
    returnToAccount('Your account has been updated.');

} catch (PDOException $error) {

    // Handle duplicate email addresses
    if ((int) ($error->errorInfo[1] ?? 0) === 1062) {

        returnToAccount(
            'This email is already used by another account.'
        );

    }

    // Handle other database errors
    error_log($error->getMessage());

    returnToAccount(
        'Unable to save your changes. Please try again.'
    );

}