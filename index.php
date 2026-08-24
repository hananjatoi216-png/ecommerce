<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hanan Khan | Personal Portfolio</title>

    <meta name="description"
          content="Professional personal portfolio website showcasing skills, services, projects and experience.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- Preloader removed: page loads immediately -->
<!-- ================= NAVBAR ================= -->

<header class="navbar">

    <div class="container nav-container">

        <a href="index.php" class="logo">
            H<span>K</span>.
        </a>

        <nav id="navMenu">

            <a href="index.php" class="active">Home</a>
            <a href="about.php">About</a>
            <a href="skills.php">Skills</a>
            <a href="services.php">Services</a>
            <a href="projects.php">Projects</a>
            <a href="experience.php">Experience</a>
            <a href="blog.php">Blog</a>
            <a href="contact.php">Contact</a>

        </nav>

        <div class="nav-actions">

            <button id="themeToggle" aria-label="Toggle theme">
                <i class="fa-solid fa-moon"></i>
            </button>

            <button id="menuToggle" class="menu-toggle" aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </button>

        </div>

    </div>

</header>


<!-- ================= HERO ================= -->

<section class="hero">

    <div class="hero-grid"></div>

    <div class="container hero-container">

        <div class="hero-content">

            <div class="availability">
                <span></span>
                Available for new projects
            </div>

            <p class="hero-small">
                HELLO, I'M
            </p>

            <h1>
                Hanan <span>Khan</span>
            </h1>

            <h2>
                I'm a
                <span id="typingText"></span>
            </h2>

            <p class="hero-description">
                I create modern, responsive and high-performance
                websites with clean code, creative interfaces and
                memorable digital experiences.
            </p>

            <div class="hero-buttons">

                <a href="projects.php" class="btn btn-primary">
                    View My Work
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

                <a href="contact.php" class="btn btn-outline">
                    Let's Talk
                    <i class="fa-regular fa-paper-plane"></i>
                </a>

            </div>

            <div class="social-links">

                <a href="#" aria-label="GitHub">
                    <i class="fa-brands fa-github"></i>
                </a>

                <a href="#" aria-label="LinkedIn">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>

                <a href="#" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="#" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>

            </div>

        </div>


        <!-- Hero Visual -->

        <div class="hero-visual">

            <div class="glow glow-one"></div>
            <div class="glow glow-two"></div>

            <div class="profile-card">

                <div class="card-top">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <div class="profile-image">

                    <div class="profile-placeholder">
                        <i class="fa-solid fa-user"></i>
                    </div>

                </div>

                <div class="code-line">
                    <span>&lt;developer&gt;</span>
                </div>

                <div class="code-line">
                    <span class="blue">name</span> =
                    <span class="green">"Hanan Khan"</span>
                </div>

                <div class="code-line">
                    <span class="blue">role</span> =
                    <span class="purple">"Full Stack Developer"</span>
                </div>

                <div class="code-line">
                    <span>&lt;/developer&gt;</span>
                </div>

            </div>

            <div class="floating-card card-html">
                <i class="fa-brands fa-html5"></i>
                HTML5
            </div>

            <div class="floating-card card-js">
                <i class="fa-brands fa-js"></i>
                JavaScript
            </div>

            <div class="floating-card card-php">
                <i class="fa-brands fa-php"></i>
                PHP
            </div>

        </div>

    </div>

</section>


<!-- ================= STATS ================= -->

<section class="stats">

    <div class="container stats-grid">

        <div class="stat-card">

            <i class="fa-solid fa-code"></i>

            <div>
                <h3 data-count="50">0</h3>
                <p>Projects Completed</p>
            </div>

        </div>


        <div class="stat-card">

            <i class="fa-solid fa-users"></i>

            <div>
                <h3 data-count="30">0</h3>
                <p>Happy Clients</p>
            </div>

        </div>


        <div class="stat-card">

            <i class="fa-solid fa-award"></i>

            <div>
                <h3 data-count="15">0</h3>
                <p>Certificates</p>
            </div>

        </div>


        <div class="stat-card">

            <i class="fa-solid fa-calendar"></i>

            <div>
                <h3 data-count="3">0</h3>
                <p>Years Experience</p>
            </div>

        </div>

    </div>

</section>


<!-- ================= ABOUT PREVIEW ================= -->

<section class="section about-preview">

    <div class="container">

        <div class="section-heading">

            <p>ABOUT ME</p>

            <h2>
                Turning Ideas Into
                <span>Digital Experiences</span>
            </h2>

        </div>


        <div class="about-grid">

            <div class="about-image">

                <div class="about-image-box">

                    <div class="image-icon">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>

                </div>

            </div>


            <div class="about-content">

                <h3>
                    Passionate Developer & Creative Problem Solver
                </h3>

                <p>
                    I'm a passionate developer who enjoys building
                    modern websites and digital experiences.
                    I focus on clean code, responsive layouts,
                    performance and beautiful user interfaces.
                </p>

                <p>
                    My goal is to transform ideas into functional,
                    attractive and user-friendly digital products.
                </p>


                <div class="about-info">

                    <div>
                        <strong>Name:</strong>
                        <span>Hanan Khan</span>
                    </div>

                    <div>
                        <strong>Profession:</strong>
                        <span>Web Developer</span>
                    </div>

                    <div>
                        <strong>Email:</strong>
                        <span>your@email.com</span>
                    </div>

                    <div>
                        <strong>Availability:</strong>
                        <span>Available</span>
                    </div>

                </div>


                <a href="about.php" class="btn btn-primary">
                    More About Me
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>

</section>


<!-- ================= SKILLS ================= -->

<section class="section skills-preview">

    <div class="container">

        <div class="section-heading center">

            <p>MY EXPERTISE</p>

            <h2>
                Skills That Bring
                <span>Ideas To Life</span>
            </h2>

        </div>


        <div class="skills-grid">

            <div class="skill-card">

                <div class="skill-icon html">
                    <i class="fa-brands fa-html5"></i>
                </div>

                <h3>HTML5</h3>

                <div class="progress">
                    <span style="width:95%"></span>
                </div>

                <small>95%</small>

            </div>


            <div class="skill-card">

                <div class="skill-icon css">
                    <i class="fa-brands fa-css3-alt"></i>
                </div>

                <h3>CSS3</h3>

                <div class="progress">
                    <span style="width:90%"></span>
                </div>

                <small>90%</small>

            </div>


            <div class="skill-card">

                <div class="skill-icon js">
                    <i class="fa-brands fa-js"></i>
                </div>

                <h3>JavaScript</h3>

                <div class="progress">
                    <span style="width:85%"></span>
                </div>

                <small>85%</small>

            </div>


            <div class="skill-card">

                <div class="skill-icon php">
                    <i class="fa-brands fa-php"></i>
                </div>

                <h3>PHP</h3>

                <div class="progress">
                    <span style="width:82%"></span>
                </div>

                <small>82%</small>

            </div>

        </div>

    </div>

</section>


<!-- ================= FEATURED PROJECTS ================= -->

<section class="section projects-preview">

    <div class="container">

        <div class="section-heading">

            <p>MY WORK</p>

            <h2>
                Featured
                <span>Projects</span>
            </h2>

        </div>


        <div class="projects-grid">


            <article class="project-card">

                <div class="project-image project-one">

                    <i class="fa-solid fa-cart-shopping"></i>

                </div>

                <div class="project-content">

                    <div class="project-tags">
                        <span>PHP</span>
                        <span>MySQL</span>
                        <span>JavaScript</span>
                    </div>

                    <h3>E-Commerce Website</h3>

                    <p>
                        A modern responsive online shopping platform
                        with product management and user-friendly UI.
                    </p>

                    <a href="projects.php">
                        View Project
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <article class="project-card">

                <div class="project-image project-two">

                    <i class="fa-solid fa-chart-line"></i>

                </div>

                <div class="project-content">

                    <div class="project-tags">
                        <span>HTML</span>
                        <span>CSS</span>
                        <span>JS</span>
                    </div>

                    <h3>Business Dashboard</h3>

                    <p>
                        Interactive dashboard with modern cards,
                        charts and responsive interface.
                    </p>

                    <a href="projects.php">
                        View Project
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <article class="project-card">

                <div class="project-image project-three">

                    <i class="fa-solid fa-mobile-screen"></i>

                </div>

                <div class="project-content">

                    <div class="project-tags">
                        <span>UI/UX</span>
                        <span>JavaScript</span>
                    </div>

                    <h3>Mobile App Landing Page</h3>

                    <p>
                        Clean and modern landing page designed
                        for a next-generation mobile application.
                    </p>

                    <a href="projects.php">
                        View Project
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>

        </div>

    </div>

</section>


<!-- ================= CTA ================= -->

<section class="cta">

    <div class="container">

        <div class="cta-box">

            <div>

                <p>HAVE A PROJECT IN MIND?</p>

                <h2>
                    Let's Build Something
                    <span>Amazing Together.</span>
                </h2>

            </div>

            <a href="contact.php" class="btn btn-primary">
                Start a Project
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </div>

</section>


<!-- ================= FOOTER ================= -->

<footer class="footer">

    <div class="container footer-grid">

        <div>

            <a href="index.php" class="logo">
                H<span>K</span>.
            </a>

            <p>
                Building modern digital experiences
                with creativity and clean code.
            </p>

        </div>


        <div>

            <h4>Quick Links</h4>

            <a href="about.php">About</a>
            <a href="projects.php">Projects</a>
            <a href="services.php">Services</a>
            <a href="contact.php">Contact</a>

        </div>


        <div>

            <h4>Connect</h4>

            <div class="footer-social">

                <a href="#"><i class="fa-brands fa-github"></i></a>
                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>

            </div>

        </div>

    </div>


    <div class="copyright">

        © 2026 Hanan Khan. All Rights Reserved.

    </div>

</footer>


<!-- Back To Top -->

<button id="backToTop">
    <i class="fa-solid fa-arrow-up"></i>
</button>


<script src="assets/js/script.js"></script>

</body>
</html>