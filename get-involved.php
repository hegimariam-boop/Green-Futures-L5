<?php

session_start();

$loggedIn = isset($_SESSION['visitor_id']);

if ($loggedIn) {

    $_SESSION['donation_token'] ??=
        bin2hex(random_bytes(32));

    $requestId = bin2hex(random_bytes(16));

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Involved | GreenFutures</title>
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
        <section class="involved-intro">
            <p class="involved-eyebrow">Take action with GreenFutures</p>
            <h1>Get Involved</h1>
            <p>Support renewable energy in a way that works for you. Every contribution and volunteer effort helps move communities toward a cleaner future.</p>
            <a class="join-button" href="#donation-options">Explore ways to help</a>
        </section>

        <section class="donation-section" id="donation-options">
            <h2>Donation Options</h2>
            <p class="section-intro">Choose a sample contribution to support clean energy education and community projects.</p>

            <?php if ($loggedIn): ?>

    <form
        class="donation-form"
        id="donation-form"
        action="donate.php"
        method="post"
        data-donation
    >

        <input
            type="hidden"
            name="donation_token"
            value="<?= $_SESSION['donation_token'] ?>"
        >

        <input
            type="hidden"
            name="request_id"
            value="<?= $requestId ?>"
        >

        <fieldset>

            <legend>Choose a donation amount</legend>

            <div class="donation-options">

                <label class="donation-card">

                    <input
                        type="radio"
                        name="donation_amount"
                        value="10"
                        required
                    >

                    <span class="donation-type">
                        One-time gift
                    </span>

                    <span class="donation-amount">
                        $10
                    </span>

                    <span class="donation-description">
                        Help share renewable energy information
                        with more people.
                    </span>

                </label>

                <label class="donation-card donation-card-featured">

                    <input
                        type="radio"
                        name="donation_amount"
                        value="25"
                    >

                    <span class="donation-type">
                        Monthly support
                    </span>

                    <span class="donation-amount">
                        $25
                    </span>

                    <span class="donation-description">
                        Support community education and outreach.
                    </span>

                </label>

                <label class="donation-card">

                    <input
                        type="radio"
                        name="donation_amount"
                        value="50"
                    >

                    <span class="donation-type">
                        One-time gift
                    </span>

                    <span class="donation-amount">
                        $50
                    </span>

                    <span class="donation-description">
                        Support local clean energy projects.
                    </span>

                </label>

            </div>

        </fieldset>

        <button class="donation-button" type="submit">
            Donate
        </button>

        <p
            class="form-feedback"
            id="donation-feedback"
            aria-live="polite"
        ></p>

    </form>

<?php else: ?>

    <p>Please log in to make a donation.</p>

    <a href="login.html" class="join-button">
        Log In
    </a>

<?php endif; ?>

            <p class="donation-note">This is a sample form. It does not process payments.</p>
        </section>

        <section class="volunteer-section" id="volunteer">
            <h2>Volunteer With Us</h2>
            <p class="section-intro">Tell us how you would like to help.</p>

            <form class="volunteer-form" id="volunteer-form">
                <label for="volunteer-name">Full name</label>
                <input id="volunteer-name" name="name" type="text" required>

                <label for="volunteer-email">Email</label>
                <input id="volunteer-email" name="email" type="email" required>

                <label for="volunteer-interest">Area of interest</label>
                <select id="volunteer-interest" name="interest" required>
                    <option value="">Choose an area</option>
                    <option value="events">Community events</option>
                    <option value="education">Education and outreach</option>
                    <option value="research">Renewable energy research</option>
                    <option value="other">Other</option>
                </select>

                <label for="volunteer-availability">Availability</label>
                <select id="volunteer-availability" name="availability" required>
                    <option value="">Choose your availability</option>
                    <option value="weekdays">Weekdays</option>
                    <option value="weekends">Weekends</option>
                    <option value="flexible">Flexible</option>
                </select>

                <label for="volunteer-message">Anything else you’d like us to know?</label>
                <textarea id="volunteer-message" name="message" rows="4"></textarea>

                <button type="submit">Send volunteer interest</button>
                <p class="form-feedback" id="volunteer-feedback" aria-live="polite"></p>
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
        const volunteerForm = document.getElementById("volunteer-form");
        const volunteerFeedback = document.getElementById("volunteer-feedback");

        volunteerForm.addEventListener("submit", (event) => {
            event.preventDefault();
            volunteerFeedback.textContent =
                "Thanks for your interest! This front-end demo does not send or save your details yet.";
        });
    </script>
    <script src="donation.js"></script>
</body>
</html>