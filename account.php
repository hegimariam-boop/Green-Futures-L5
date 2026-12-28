<?php

session_start();
$loggedIn = isset($_SESSION['visitor_id']);
header('Cache-Control: no-store');

// Protect the account page
if (!isset($_SESSION['visitor_id'])) {

    header('Location: login.html');
    exit;

}

$_SESSION['update_token'] ??= bin2hex(random_bytes(32));
$_SESSION['delete_token'] ??= bin2hex(random_bytes(32));
$message = $_SESSION['account_message'] ?? '';

unset($_SESSION['account_message']);

try {

    // Connect to the database
    require __DIR__ . '/db.php';

    // Retrieve the logged-in visitor
    $statement = $db->prepare(
    'SELECT visitor_number, first_name, last_name, email
     FROM visitors
     WHERE id = :id'
);

    $statement->execute([
        'id' => $_SESSION['visitor_id']
    ]);

    $visitor = $statement->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $error) {

    error_log($error->getMessage());

    http_response_code(500);

    exit('Unable to load your account. Please try again.');
}

// Check whether the account still exists
if (!$visitor) {

    $_SESSION = [];

    session_destroy();

    header('Location: login.html');
    exit;

}

// Check the selected sorting order
$oldestFirst = ($_GET['sort'] ?? '') === 'oldest';

// Prepare donation variables
$historyError = false;
$donations = [];

try {

    // Retrieve donations belonging to the logged-in visitor
    $sql = 'SELECT amount,
                   currency,
                   donation_type,
                   donation_date,
                   status
            FROM donations
            WHERE visitor_id = :visitor';

    // Arrange donations by date
    $sql .= $oldestFirst
        ? ' ORDER BY donation_date ASC, id ASC'
        : ' ORDER BY donation_date DESC, id DESC';

    // Prepare the SQL query
    $history = $db->prepare($sql);

    // Use the logged-in visitor's ID
    $history->execute([
        'visitor' => $_SESSION['visitor_id']
    ]);

    // Retrieve all matching donations
    $donations = $history->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $error) {

    error_log($error->getMessage());

    $historyError = true;

}

// Display information safely
function escapeHtml(string $value): string {

    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account | GreenFutures</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav aria-label="Main navigation">
    <div class="logo">GreenFutures</div>
    <ul class="desktop-nav">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="get-involved.php">Get Involved</a></li>
        <li><a href="latest-news.php">Latest News</a></li>
        <li><a href="#policy-advocacy">Policy Advocacy</a></li>
        <li><a href="resources.php">Resources</a></li>
        <li><a href="#contact">Contact</a></li>
            
        <?php if ($loggedIn): ?>

    <li>
        <a href="account.php">My Account</a>
    </li>

<?php else: ?>

    <li>
        <a href="login.html">Log In</a>
    </li>

<?php endif; ?>

</ul>

<details class="mobile-nav">
        <summary>Menu</summary>
        <ul class="mobile-nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="get-involved.php">Get Involved</a></li>
            <li><a href="latest-news.php">Latest News</a></li>
            <li><a href="#policy-advocacy">Policy Advocacy</a></li>
            <li><a href="resources.php">Resources</a></li>
            <li><a href="#contact">Contact</a></li>
                
        <?php if ($loggedIn): ?>

    <li>
        <a href="account.php">My Account</a>
    </li>

<?php else: ?>

    <li>
        <a href="login.html">Log In</a>
    </li>

<?php endif; ?>

</ul>
    </details>
</nav>

    <main>
        <section class="account-section">
            <header class="account-heading">
                <p class="account-eyebrow">Your GreenFutures profile</p>
                <h1>Welcome, <?= escapeHtml($visitor['first_name']) ?>!</h1>
                <p>Edit the contact details connected to your account.</p>
            </header>

            <p class="visitor-number">

    <strong>Visitor ID:</strong>

    <?= escapeHtml($visitor['visitor_number'] ?? 'Pending') ?>

</p>

            <form
    class="contact-form account-form"
    id="account-form"
    action="update_account.php"
    method="post">

    <input
    type="hidden"
    name="update_token"
    value="<?= $_SESSION['update_token'] ?>"
>
                <label for="account-first-name">First name</label>
                <input id="account-first-name" name="first_name" type="text" autocomplete="given-name" required value="<?= escapeHtml($visitor['first_name']) ?>">

                <label for="account-last-name">Last name</label>
                <input id="account-last-name" name="last_name" type="text" autocomplete="family-name" required value="<?= escapeHtml($visitor['last_name']) ?>">

                <label for="account-email">Email address</label>
                <input id="account-email" name="email" type="email" autocomplete="email" required value="<?= escapeHtml($visitor['email']) ?>">

                <button type="submit">Save changes</button>
                <?php if ($message !== ''): ?>

    <p class="update-message" role="status">

        <?= escapeHtml($message) ?>

    </p>

<?php endif; ?>
            </form>
            <section class="donation-history"
         id="history"
         aria-labelledby="history-title">

    <h2 id="history-title">Donation History</h2>

    <?php if ($historyError): ?>

        <p role="alert">
            Unable to load donations.
            Please try again later.
        </p>

    <?php elseif (!$donations): ?>

        <p>You haven't made any donations yet.</p>

    <?php else: ?>

        <p>
            Donations recorded:
            <?= count($donations) ?>
        </p>

        <a href="account.php?sort=<?= $oldestFirst
            ? 'newest' : 'oldest' ?>#history">

            <?= $oldestFirst
                ? 'Show newest first'
                : 'Show oldest first' ?>

        </a>

        <div class="history-scroll"
             tabindex="0"
             role="region"
             aria-label="My donations">

            <table>

                <thead>

                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Type</th>
                        <th scope="col">Status</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($donations as $row): ?>

                        <tr>

                            <td>
                                <?= escapeHtml(
                                    $row['donation_date']
                                ) ?>
                            </td>

                            <td>
                                <?= number_format(
                                    (float) $row['amount'], 2
                                ) ?>

                                <?= escapeHtml(
                                    $row['currency']
                                ) ?>
                            </td>

                            <td>
                                <?= escapeHtml(
                                    ucfirst(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $row['donation_type']
                                        )
                                    )
                                ) ?>
                            </td>

                            <td>
                                <?= escapeHtml(
                                    ucfirst($row['status'])
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</section>
            
            <section class="delete-section">

    <h2>Delete Account</h2>

    <p class="delete-warning">
        Deleting your account will permanently remove
        your profile information. This action cannot be undone.
    </p>

    <form action="delete_account.php" method="post">

        <input
            type="hidden"
            name="delete_token"
            value="<?= $_SESSION['delete_token'] ?>"
        >

        <label for="current-password">
            Enter your current password
        </label>

        <input
            type="password"
            id="current-password"
            name="current_password"
            autocomplete="current-password"
            required
        >

        <label class="delete-confirmation">

            <input
                type="checkbox"
                name="confirm_delete"
                value="yes"
                required
            >

            I confirm that I want to permanently
            delete my account.

        </label>

        <button type="submit" class="delete-btn">
            Delete My Account
        </button>

    </form>

</section>


            <form action="logout.php" method="post">

    <input
        type="hidden"
        name="token"
        value="<?= $_SESSION['logout_token'] ?>"
    >

    <button type="submit" class="logout-btn">
        Log Out
    </button>

</form>
        </section>
    </main>

    <footer class="site-footer">
        <p class="footer-name">GreenFutures</p>
        <p>Working together for a cleaner, greener future.</p>
    <div class="footer-links">
        <a href="politics.html#privacy">Privacy</a>
        <a href="politics.html#copyright">Copyright</a>
        <a href="politics.html#cookies">Cookies</a>
    </div>
        <p class="copyright">&copy; 2026 GreenFutures</p>
    </footer>

</body>
</html>