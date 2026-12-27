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
    $db->beginTransaction();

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
    $visitorId = (int) $db->lastInsertId();
    if ($visitorId < 1 || $visitorId > 999999) {

    throw new RuntimeException(
        'Visitor ID outside the six-digit range.'
    );

}

$visitorNumber = 'PP' . str_pad((string) $visitorId, 6, '0', STR_PAD_LEFT);
$update = $db->prepare(
    'UPDATE visitors
     SET visitor_number = :number
     WHERE id = :id'
);
$update->execute([
    'number' => $visitorNumber,
    'id' => $visitorId
]);
$db->commit();

    echo 'Registration successful.';
    echo '<br><br>';

echo 'Your visitor number is: ' . $visitorNumber;

echo '<br><br>';

echo '<a href="login.html">Log In</a>';
} catch (Throwable $error) {

    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }

    if (
        $error instanceof PDOException &&
        (int) ($error->errorInfo[1] ?? 0) === 1062 &&
        !isset($visitorId)
    ) {

        exit('This email is already registered.');

    }

    error_log($error->getMessage());

    http_response_code(500);

    echo 'Registration could not be completed.';
}