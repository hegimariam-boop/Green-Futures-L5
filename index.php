<?php

session_start();

$loggedIn = isset($_SESSION['visitor_id']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenFutures</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Navigation Bar -->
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

    <!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Powering a Greener Future</h1>
        <p>
            Discover renewable energy solutions and join us in creating
            a cleaner, healthier and more sustainable future.
        </p>
        <?php if (!$loggedIn): ?>

    <button
        type="button"
        class="join-button"
        id="open-signup">
        Join Us
    </button>

<?php else: ?>

    <a href="account.php" class="join-button">
        View My Account
    </a>

<?php endif; ?>
    </div>

    <div class="hero-image">
        <img src="images/hero.jpg" alt="Wind turbines across a green landscape">
    </div>
</section>

<dialog id="signup-dialog">
    <h2>Join GreenFutures</h2>

    <form action="register.php" method="post">
        <label for="signup-first-name">First name</label>
        <input id="signup-first-name" name="first_name" type="text" required>

        <label for="signup-last-name">Last name</label>
        <input id="signup-last-name" name="last_name" type="text" required>

        <label for="signup-email">Email</label>
        <input id="signup-email" name="email" type="email" required>

        <label for="signup-password">Password</label>
        <input id="signup-password" name="password" type="password" required>

        <button type="button" id="close-signup">Close</button>
        <button type="submit">Sign up</button>
    </form>
</dialog>

<section class="projects-section" aria-labelledby="projects-title">
    <div class="projects-heading">
        <p class="projects-eyebrow">Featured projects</p>
        <h2 id="projects-title">Clean energy in action</h2>
        <p>Explore practical ways communities can take part in the renewable energy transition.</p>
    </div>

    <div class="project-carousel">
        <div class="project-track"
             id="project-track"
             role="region"
             aria-roledescription="carousel"
             aria-label="Featured renewable energy projects"
             tabindex="0">
            <article class="project-card" aria-roledescription="slide" aria-label="1 of 3">
                <div class="project-visual">
                    <img src="images/solar-rooftops.jpg" alt="Solar panels installed on a home rooftop">
                    <span class="project-number">01 / 03</span>
                </div>
                <div class="project-content">
                    <p class="project-category">COMMUNITY SOLAR</p>
                    <h3>Solar power, shared locally</h3>
                    <p>Community solar projects can help more households benefit from clean electricity, even when rooftop panels are not an option.</p>
                </div>
            </article>

            <article class="project-card" aria-roledescription="slide" aria-label="2 of 3">
                <div class="project-visual">
                    <img src="images/wind-farm.jpg" alt="Wind turbines across open fields">
                    <span class="project-number">02 / 03</span>
                </div>
                <div class="project-content">
                    <p class="project-category">WIND ENERGY</p>
                    <h3>Turning wind into power</h3>
                    <p>Wind projects use a natural resource to generate electricity and can be part of a community’s wider clean energy plan.</p>
                </div>
            </article>

            <article class="project-card" aria-roledescription="slide" aria-label="3 of 3">
                <div class="project-visual">
                    <img src="images/community-project.jpg" alt="A community team planning a project together">
                    <span class="project-number">03 / 03</span>
                </div>
                <div class="project-content">
                    <p class="project-category">COMMUNITY ACTION</p>
                    <h3>People powering change</h3>
                    <p>Local groups can bring people together to learn about renewable energy and support practical clean energy projects.</p>
                </div>
            </article>
        </div>

        <div class="project-carousel-footer">
            <div class="project-dots" role="group" aria-label="Choose a featured project">
                <button type="button" class="project-dot" aria-label="Show project 1" aria-current="true"></button>
                <button type="button" class="project-dot" aria-label="Show project 2" aria-current="false"></button>
                <button type="button" class="project-dot" aria-label="Show project 3" aria-current="false"></button>
            </div>

            <div class="project-controls">
                <span id="project-count" aria-live="polite">01 / 03</span>
                <button type="button" class="project-arrow" id="project-previous" aria-label="Previous project">&#8249;</button>
                <button type="button" class="project-arrow" id="project-next" aria-label="Next project">&#8250;</button>
            </div>
        </div>
    </div>
</section>

<section class="why-renewable" id="why-renewable">
    <h2>Why Renewable Energy?</h2>

    <p>
        Renewable energy comes from natural sources that are replenished over
        time, such as sunlight, wind, and water. Using these sources can reduce
        pollution and help tackle climate change.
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


<section class="get-involved" id="get-involved">
    <h2>Be Part of the Change</h2>

    <p>
        Every action helps build a cleaner future. Learn about renewable energy,
        volunteer in your community, or support projects that make a difference.
    </p>

    <a href="get-involved.php" class="join-button">Get Involved</a>
</section>


<section class="latest-news" id="latest-news">
    <h2>Latest News</h2>
    <p class="news-intro">Recent renewable energy updates from the U.S. Energy Information Administration.</p>

    <div class="news-cards">
        <article class="news-card">
            <p class="news-date"><time datetime="2026-10-30">October 30, 2026</time> · EIA</p>
            <h3>Solar projects are increasingly paired with batteries</h3>
            <p>EIA reports that more new utility-scale solar capacity is being built alongside battery storage.</p>
            <a class="news-link" href="https://www.eia.gov/todayinenergy/detail.php?id=68384">Read the article</a>
        </article>

        <article class="news-card">
            <p class="news-date"><time datetime="2026-10-16">October 16, 2026</time> · EIA</p>
            <h3>Small-scale solar generation has grown</h3>
            <p>EIA looks at how rooftop solar generation in the United States changed over the last decade.</p>
            <a class="news-link" href="https://www.eia.gov/Todayinenergy/detail.php?id=68324">Read the article</a>
        </article>
    </div>

    <p class="all-news-wrap"><a class="all-news-link" href="latest-news.php">View all latest news</a></p>
</section>

<section class="policy-advocacy" id="policy-advocacy">
    <h2>Policy Advocacy</h2>
    <h3>Support solar panels on local schools.</h3>
    <p>GreenFutures wants local schools to have access to rooftop solar so they can use more clean energy and reduce their electricity costs. We’re encouraging school leaders and community members to explore practical solar projects and share their support.</p>
    <a class="join-button policy-campaign-button" href="get-involved.php#volunteer">Volunteer for this campaign</a>
</section>

<section class="resources-section" id="resources">
    <h2>Educational Resources</h2>
    <p>Guides, infographics, and videos to help you learn about renewable energy.</p>

    <div class="resource-cards">
        <article class="resource-card">
            <h3>Renewable Energy Guide</h3>
            <p>A downloadable guide to electricity from renewable sources.</p>
            <a class="resource-link" href="resources.php#downloadable">View the guide</a>
        </article>

        <article class="resource-card">
            <h3>Clean Energy Infographic</h3>
            <p>A visual introduction to renewable energy around the world.</p>
            <a class="resource-link" href="resources.php#infographic">View the infographic</a>
        </article>

        <article class="resource-card">
            <h3>Wind Turbines 101</h3>
            <p>Watch an explanation of how wind turbines generate electricity.</p>
            <a class="resource-link" href="resources.php#videos">Watch the video</a>
        </article>
    </div>

    <p class="all-news-wrap"><a class="all-news-link" href="resources.php">Browse all resources</a></p>
</section>

<section class="contact-section" id="contact">
    <h2>Contact Us</h2>
    <p>Have a question or suggestion? Send us a message.</p>

    <form class="contact-form">
        <label for="contact-name">Name</label>
        <input id="contact-name" name="name" type="text" required>

        <label for="contact-email">Email</label>
        <input id="contact-email" name="email" type="email" required>

        <label for="contact-message">Message</label>
        <textarea id="contact-message" name="message" rows="5" required></textarea>

        <button type="submit">Send Message</button>
    </form>
</section>

<footer class="site-footer">
    <p class="footer-name">GreenFutures</p>
    <p>Working together for a cleaner, greener future.</p>

    <div class="footer-links">
        <a href="politics.html#privacy">Privacy</a>
        <a href="politics.html#copyright">Copyright</a>
        <a href="politics.html#cookies">Cookies</a>
    </div>

    <div class="social-links">
        <a href="#" aria-label="GreenFutures on Instagram">Instagram</a>
        <a href="#" aria-label="GreenFutures on Twitter">Twitter</a>
    </div>

    <p class="copyright">&copy; 2026 GreenFutures</p>
</footer>

<aside class="cookie-banner" id="cookie-banner">
    <p>We use cookies to improve your experience on our website.</p>
    <button type="button" id="accept-cookies">Accept cookies</button>
</aside>

<script>
    const cookieBanner = document.getElementById("cookie-banner");
    const acceptCookiesButton = document.getElementById("accept-cookies");

    if (localStorage.getItem("cookiesAccepted") === "yes") {
        cookieBanner.hidden = true;
    }

    acceptCookiesButton.addEventListener("click", () => {
        localStorage.setItem("cookiesAccepted", "yes");
        cookieBanner.hidden = true;
    });
</script>

<script>
    const signupDialog = document.getElementById("signup-dialog");
    const openSignupButton = document.getElementById("open-signup");
    const closeSignupButton = document.getElementById("close-signup");
    const signupForm = signupDialog.querySelector("form");

    if (openSignupButton) {
    openSignupButton.addEventListener("click", () => {
        signupDialog.showModal();
    });
}

    closeSignupButton.addEventListener("click", () => {
        signupDialog.close();
    });
</script>


<script>
    const projectTrack = document.getElementById("project-track");
    const projectSlides = Array.from(projectTrack.querySelectorAll(".project-card"));
    const projectDots = Array.from(document.querySelectorAll(".project-dot"));
    const projectCount = document.getElementById("project-count");
    const projectPrevious = document.getElementById("project-previous");
    const projectNext = document.getElementById("project-next");
    let activeProject = 0;

    function updateProjectControls() {
        projectDots.forEach((dot, index) => {
            dot.setAttribute("aria-current", index === activeProject ? "true" : "false");
        });
        projectCount.textContent =
            String(activeProject + 1).padStart(2, "0") + " / " +
            String(projectSlides.length).padStart(2, "0");
    }

    function showProject(index) {
        activeProject = (index + projectSlides.length) % projectSlides.length;
        projectTrack.scrollTo({
            left: activeProject * projectTrack.clientWidth,
            behavior: "smooth"
        });
        updateProjectControls();
    }

    projectPrevious.addEventListener("click", () => showProject(activeProject - 1));
    projectNext.addEventListener("click", () => showProject(activeProject + 1));

    projectDots.forEach((dot, index) => {
        dot.addEventListener("click", () => showProject(index));
    });

    projectTrack.addEventListener("keydown", (event) => {
        if (event.key === "ArrowLeft") {
            showProject(activeProject - 1);
        } else if (event.key === "ArrowRight") {
            showProject(activeProject + 1);
        }
    });

    projectTrack.addEventListener("scroll", () => {
        const newIndex = Math.round(projectTrack.scrollLeft / projectTrack.clientWidth);
        if (newIndex !== activeProject && newIndex >= 0 && newIndex < projectSlides.length) {
            activeProject = newIndex;
            updateProjectControls();
        }
    });
</script>
</body>
</html>