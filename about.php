<?php
$pageTitle = "About Me | Hanan Khan";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?></title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">

<style>
.page-hero{
    padding:160px 0 90px;
    text-align:center;
    background:
    radial-gradient(circle at 20% 20%,rgba(124,58,237,.18),transparent 30%),
    radial-gradient(circle at 80% 30%,rgba(6,182,212,.12),transparent 30%);
}
.page-hero h1{
    font-family:Poppins;
    font-size:clamp(45px,7vw,75px);
}
.page-hero p{
    color:var(--muted);
    max-width:650px;
    margin:15px auto;
}
.timeline{
    position:relative;
    max-width:850px;
    margin:auto;
}
.timeline::before{
    content:"";
    position:absolute;
    left:50%;
    top:0;
    bottom:0;
    width:2px;
    background:linear-gradient(var(--primary),var(--secondary));
}
.timeline-item{
    width:50%;
    padding:20px 40px;
    position:relative;
}
.timeline-item:nth-child(even){
    margin-left:50%;
}
.timeline-dot{
    position:absolute;
    width:15px;
    height:15px;
    background:var(--secondary);
    border-radius:50%;
    top:35px;
    right:-8px;
    box-shadow:0 0 20px var(--secondary);
}
.timeline-item:nth-child(even) .timeline-dot{
    left:-7px;
}
.timeline-box{
    padding:25px;
    background:var(--card);
    border:1px solid var(--border);
    border-radius:18px;
}
.timeline-box h3{
    margin-bottom:5px;
}
.timeline-box p{
    color:var(--muted);
    font-size:14px;
}
@media(max-width:700px){
    .timeline::before{left:8px}
    .timeline-item,
    .timeline-item:nth-child(even){
        width:100%;
        margin-left:0;
        padding-left:35px;
        padding-right:0;
    }
    .timeline-dot,
    .timeline-item:nth-child(even) .timeline-dot{
        left:1px;
        right:auto;
    }
}
</style>
</head>

<body>

<header class="navbar">
<div class="container nav-container">

<a href="index.php" class="logo">H<span>K</span>.</a>

<nav id="navMenu">
<a href="index.php">Home</a>
<a href="about.php" class="active">About</a>
<a href="skills.php">Skills</a>
<a href="services.php">Services</a>
<a href="projects.php">Projects</a>
<a href="experience.php">Experience</a>
<a href="blog.php">Blog</a>
<a href="contact.php">Contact</a>
</nav>

<div class="nav-actions">
<button id="themeToggle"><i class="fa-solid fa-moon"></i></button>
<button id="menuToggle" class="menu-toggle">
<i class="fa-solid fa-bars"></i>
</button>
</div>

</div>
</header>


<section class="page-hero">
<div class="container">

<p>GET TO KNOW ME</p>

<h1>About <span>Me</span></h1>

<p>
I'm a passionate web developer focused on creating
modern, responsive and user-friendly digital experiences.
</p>

</div>
</section>


<section class="section">

<div class="container about-grid">

<div class="about-image">

<div class="about-image-box">

<div class="image-icon">
<i class="fa-solid fa-user-tie"></i>
</div>

</div>

</div>


<div class="about-content">

<h3>I'm Hanan Khan</h3>

<p>
I'm a creative and passionate web developer who loves
turning ideas into beautiful and functional websites.
</p>

<p>
I work with modern web technologies and focus on
responsive design, clean code, performance and
excellent user experience.
</p>

<div class="about-info">

<div>
<strong>NAME</strong>
<span>Hanan Khan</span>
</div>

<div>
<strong>ROLE</strong>
<span>Web Developer</span>
</div>

<div>
<strong>EMAIL</strong>
<span>your@email.com</span>
</div>

<div>
<strong>STATUS</strong>
<span>Available</span>
</div>

</div>

<a href="resume.php" class="btn btn-primary">
View My Resume
<i class="fa-solid fa-arrow-right"></i>
</a>

</div>

</div>

</section>


<section class="section skills-preview">

<div class="container">

<div class="section-heading center">

<p>MY JOURNEY</p>

<h2>
Experience &
<span>Growth</span>
</h2>

</div>


<div class="timeline">

<div class="timeline-item">

<div class="timeline-dot"></div>

<div class="timeline-box">

<small>2026 - Present</small>

<h3>Full Stack Developer</h3>

<p>
Building complete web applications using
frontend, backend and database technologies.
</p>

</div>

</div>


<div class="timeline-item">

<div class="timeline-dot"></div>

<div class="timeline-box">

<small>2025 - 2026</small>

<h3>Frontend Developer</h3>

<p>
Created responsive interfaces and interactive
web experiences using HTML, CSS and JavaScript.
</p>

</div>

</div>


<div class="timeline-item">

<div class="timeline-dot"></div>

<div class="timeline-box">

<small>2024 - 2025</small>

<h3>Web Development Journey</h3>

<p>
Started developing websites and building
professional projects.
</p>

</div>

</div>

</div>

</div>

</section>


<footer class="footer">

<div class="container footer-grid">

<div>
<a href="index.php" class="logo">H<span>K</span>.</a>
<p>Building modern digital experiences with creativity and clean code.</p>
</div>

<div>
<h4>Quick Links</h4>
<a href="index.php">Home</a>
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

<script src="assets/js/script.js"></script>

</body>
</html>