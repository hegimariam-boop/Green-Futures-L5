<?php

session_start();

$loggedIn = isset($_SESSION['visitor_id']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Renewable Energy | GreenFutures</title>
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
        <section class="why-renewable" id="why-renewable">
            <h2>About Renewable Energy</h2>
            <p>
                Renewable energy comes from natural sources that are replenished
                over time, such as sunlight, wind, and water. Using these sources
                can reduce pollution and help tackle climate change.
            </p>

            <div class="energy-types">
                <article class="energy-card">
                    <img src="images/solar.jpg" alt="Solar panels in sunlight">
                    <h3>Solar</h3>
                    <p>Solar panels turn sunlight into electricity.</p>
                </article>

                <article class="energy-card">
                    <img src="images/wind.jpg" alt="Wind turbines generating electricity">
                    <h3>Wind</h3>
                    <p>Wind turbines use moving air to generate electricity.</p>
                </article>

                <article class="energy-card">
                    <img src="images/hydro.jpg" alt="Water flowing through a hydropower station">
                    <h3>Hydropower</h3>
                    <p>Hydropower uses flowing water to produce electricity.</p>
                </article>
            </div>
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