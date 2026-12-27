<?php

session_start();

$loggedIn = isset($_SESSION['visitor_id']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy, Copyright &amp; Cookies | GreenFutures</title>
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

    <main class="policy-page">
        <header class="policy-heading">
            <h1>Our Policies</h1>
            <p>Information about privacy, copyright, and cookies on the GreenFutures website.</p>
        </header>

        <section class="policy-card" id="privacy">
            <h2>Privacy</h2>
            <p>GreenFutures respects your privacy. Any information you enter into a form on this demonstration website is used only to show how the form works. The site does not send or store form submissions on a server.</p>
        </section>

        <section class="policy-card" id="copyright">
            <h2>Copyright</h2>
            <p>The GreenFutures website text and design are provided for this educational project. Images may belong to their respective creators or owners and should be used according to their licences.</p>
        </section>

        <section class="policy-card" id="cookies">
            <h2>Cookies</h2>
            <p>This demonstration site uses your browser's local storage to remember whether you accepted the cookie notice. It does not use that choice to track you across other websites.</p>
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