<?php

session_start();
$loggedIn = isset($_SESSION['visitor_id']);
header('Cache-Control: no-store');

// Protect the account page
if (!isset($_SESSION['visitor_id'])) {

    header('Location: login.html');
    exit;

}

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

            <form class="contact-form account-form" id="account-form">
                <label for="account-first-name">First name</label>
                <input id="account-first-name" name="first_name" type="text" autocomplete="given-name" required value="<?= escapeHtml($visitor['first_name']) ?>">

                <label for="account-last-name">Last name</label>
                <input id="account-last-name" name="last_name" type="text" autocomplete="family-name" required value="<?= escapeHtml($visitor['last_name']) ?>">

                <label for="account-email">Email address</label>
                <input id="account-email" name="email" type="email" autocomplete="email" required value="<?= escapeHtml($visitor['email']) ?>">

                <button type="submit">Save changes</button>
                <p id="account-feedback" class="account-feedback" aria-live="polite"></p>
            </form>

            <section class="account-panel" aria-labelledby="donation-history-heading">
                <h2 id="donation-history-heading">Donation History</h2>
                <p class="donation-history-empty">You haven’t made any donations yet.</p>
                <p class="account-panel-note">Your donations will appear here when account records are connected.</p>
            </section>

            <section class="account-panel delete-account-panel" aria-labelledby="delete-account-heading">
                <h2 id="delete-account-heading">Delete Account</h2>
                <p>Deleting your account will permanently remove its profile and donation records.</p>
                <button class="delete-account-button" id="delete-account-button" type="button">Delete account</button>
                <p class="delete-account-feedback" id="delete-account-feedback" aria-live="polite"></p>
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

    <script>
        const accountForm = document.getElementById("account-form");
        const accountFeedback = document.getElementById("account-feedback");

        accountForm.addEventListener("submit", (event) => {
            event.preventDefault();
            accountFeedback.textContent =
                "This profile form is ready, but changes are not saved until account storage is connected.";
        });
        const deleteAccountButton = document.getElementById("delete-account-button");
        const deleteAccountFeedback = document.getElementById("delete-account-feedback");

        deleteAccountButton.addEventListener("click", () => {
            const confirmed = window.confirm(
                "Are you sure you want to request account deletion? This demo is not connected to a database, so it cannot delete your account yet."
            );

            deleteAccountFeedback.textContent = confirmed
                ? "Account deletion is not connected yet, so your account has not been deleted."
                : "Account deletion cancelled.";
        });
    </script>
</body>
</html>