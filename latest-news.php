<?php

session_start();

$loggedIn = isset($_SESSION['visitor_id']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latest News | GreenFutures</title>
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

    <main class="news-page">
        <header class="news-page-intro">
            <h1>Latest News</h1>
            <p>Renewable energy articles plus updates from GreenFutures community projects.</p>
        </header>

        <section class="news-page-list" aria-label="Renewable energy news and GreenFutures updates">
    <article class="news-card greenfutures-update">
        <p class="news-date">GreenFutures project update</p>
        <h2>Neighbors explore solar power at a community workshop</h2>
        <p>At a sample GreenFutures community workshop, participants learned how rooftop solar panels turn sunlight into electricity, discussed questions to ask when exploring solar energy, and shared ideas for bringing clean energy projects to their neighborhoods.</p>
        <a class="news-link" href="get-involved.php#volunteer">Get involved in a future project</a>
    </article>
    <article class="news-card">
        <p class="news-date"><time datetime="2026-10-30">October 30, 2026</time> · U.S. EIA</p>
        <h2>The share of solar generation with co-located battery storage is increasing</h2>
        <p>EIA reports that more utility-scale solar projects are being paired with batteries, which can store electricity for use at another time.</p>
        <a class="news-link" href="https://www.eia.gov/todayinenergy/detail.php?id=68384">Read the full EIA article</a>
    </article>

    
    <article class="news-card">
        <p class="news-date"><time datetime="2026-10-16">October 16, 2026</time> · U.S. EIA</p>
        <h2>U.S. small-scale solar generation has quadrupled in the last decade</h2>
        <p>EIA’s review describes the growth of rooftop solar generation in the United States over the last ten years.</p>
        <a class="news-link" href="https://www.eia.gov/Todayinenergy/detail.php?id=68324">Read the full EIA article</a>
    </article>

    
    <article class="news-card">
        <p class="news-date"><time datetime="2026-10-14">October 14, 2026</time> · U.S. EIA</p>
        <h2>Monthly wind generation in ISO New England is up from last year</h2>
        <p>EIA compares wind generation in the New England grid region during the first nine months of 2026 with the same period in 2025.</p>
        <a class="news-link" href="https://www.eia.gov/todayinEnergy/detail.php?id=68304">Read the full EIA article</a>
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