<?php
    session_start();

// Check the request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Please use the login form.');
}

// Receive login information
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validate the inputs
if ($email === '' || $password === '') {
    exit('Please enter your email and password.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Please enter a valid email address.');
}

try {
    // Connect to the database
    require __DIR__ . '/db.php';

    $db->beginTransaction();

    // Retrieve the visitor
    $statement = $db->prepare(
        'SELECT id, first_name, password_hash,
                failed_attempts, locked_until,
                (locked_until > NOW()) AS is_locked
         FROM visitors
         WHERE email = :email
         FOR UPDATE'
    );

    $statement->execute([
        'email' => $email
    ]);

    $visitor = $statement->fetch(PDO::FETCH_ASSOC);

    // Check whether the visitor exists
    if (!$visitor) {
        $db->commit();

        exit('Invalid email or password.');
    }

    // Check whether the account is currently locked
    if ($visitor['is_locked']) {
        $db->commit();

        exit('Account temporarily locked. Please wait until the three minutes have passed.');
    }

    // Retrieve previous failed attempts
    $attempts = (int) $visitor['failed_attempts'];

    // Start again if the previous lockout has expired
    if ($visitor['locked_until'] !== null) {
        $attempts = 0;
    }

    // Check the password
    if (!password_verify($password, $visitor['password_hash'])) {

        $attempts++;

        // Lock the account after three failed attempts
        if ($attempts >= 3) {

            $lock = $db->prepare(
                'UPDATE visitors
                 SET failed_attempts = 3,
                     locked_until = DATE_ADD(NOW(), INTERVAL 3 MINUTE)
                 WHERE id = :id'
            );

            $lock->execute([
                'id' => $visitor['id']
            ]);

            $db->commit();

            echo 'Account locked for 3 minutes after 3 failed attempts.';

            echo '<br><br>';

            echo 'New to GreenFutures? ';
            echo '<a href="index.php">Go to Join Us</a>.';

            exit;
        }

        // Save the first and second failed attempts
        $update = $db->prepare(
            'UPDATE visitors
             SET failed_attempts = :attempts,
                 locked_until = NULL
             WHERE id = :id'
        );

        $update->execute([
            'attempts' => $attempts,
            'id' => $visitor['id']
        ]);

        $db->commit();

        // Display remaining attempts
        $remaining = 3 - $attempts;

        exit("Invalid email or password. Attempts remaining: $remaining.");
    }

    // Reset attempts after successful login
    $reset = $db->prepare(
        'UPDATE visitors
         SET failed_attempts = 0,
             locked_until = NULL
         WHERE id = :id'
    );

    $reset->execute([
        'id' => $visitor['id']
    ]);

    $db->commit();

    // Display successful login
    session_regenerate_id(true);

$_SESSION['visitor_id'] = (int) $visitor['id'];

$_SESSION['logout_token'] = bin2hex(random_bytes(32));

header('Location: account.php', true, 303);
exit;

} catch (PDOException $error) {

    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }

    error_log($error->getMessage());

    http_response_code(500);

    echo 'Login could not be completed. Please try again.';
}
