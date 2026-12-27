<?php

session_start();

$loggedIn = isset($_SESSION['visitor_id']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Educational Resources | GreenFutures</title>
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

    <main class="resources-page">
        <header class="resources-page-intro">
            <h1>Educational Resources</h1>
            <p>Learn about renewable energy through guides, infographics, and videos from trusted energy organizations.</p>
        </header>

        <section class="resource-page-list" aria-label="Renewable energy learning resources">
            <article class="resource-card" id="downloadable">
                <p class="resource-type">DOWNLOADABLE GUIDE</p>
                <h2>Electricity from Renewable Energy</h2>
                <p>A U.S. Department of Energy educational guide introducing electricity from renewable sources.</p>
                <a class="resource-link" href="https://www.energy.gov/sites/prod/files/2014/06/f16/lesson300.pdf">Open or download the PDF guide</a>
            </article>

            <article class="resource-card" id="infographic">
                <p class="resource-type">INFOGRAPHIC</p>
                <h2>Renewable Energy Growth</h2>
                <p>An International Renewable Energy Agency infographic illustrating renewable energy growth. Published in 2017.</p>
                <a class="resource-link" href="https://www.irena.org/-/media/Files/IRENA/Agency/Publication/2017/Mar/IRENA_Renewable_Energy_Growth_infographic_2017.pdf?hash=C3AEC4BCD3DFA5C1CE7EA4BDC4959D76280C78A7&amp;la=en">Open or download the infographic PDF</a>
            </article>

            <article class="resource-card" id="videos">
                <p class="resource-type">VIDEO</p>
                <h2>Wind Turbines 101</h2>
                <p>Watch a U.S. Department of Energy video explaining how wind turbines produce electricity.</p>
                <a class="resource-link" href="https://www.energy.gov/cmei/systems/multimedia">Watch the video on Energy.gov</a>
            </article>

            <article class="resource-card">
                <p class="resource-type">LEARN MORE</p>
                <h2>Renewable Energy Sources</h2>
                <p>Explore an overview of renewable energy sources from the U.S. Energy Information Administration.</p>
                <a class="resource-link" href="https://www.eia.gov/kids/energy-sources/Renewable/">Explore the EIA guide</a>
            </article>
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