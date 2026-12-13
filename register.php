<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Please submit the Join Us form from the home page.');
}

$firstName = trim($_POST['first_name'] ?? '');
$lastName = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($firstName === '' || $lastName === '' || $email === '' || $password === '') {
    exit('Please fill in all four fields.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Please enter a valid email address.');
}

//Send the values to the db

try {
    require __DIR__ . '/db.php';

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $statement = $db->prepare(
        'INSERT INTO visitors (first_name, last_name, email, password_hash)
         VALUES (:first_name, :last_name, :email, :password_hash)'
    );

    $statement->execute([
        'first_name'    => $firstName,
        'last_name'     => $lastName,
        'email'         => $email,
        'password_hash' => $passwordHash
    ]);

    echo 'Registration successful.';
} catch (PDOException $error) {
    if ((int) ($error->errorInfo[1] ?? 0) === 1062) {
        echo 'This email is already registered.';
    } else {
        error_log($error->getMessage());
        http_response_code(500);
        echo 'Registration could not be completed.';
    }
}