<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Resume | Hanan Khan</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">

<style>

.resume{
    max-width:900px;
    margin:auto;
    background:#101521;
    border:1px solid var(--border);
    padding:55px;
    border-radius:25px;
}

.resume-header{
    display:flex;
    justify-content:space-between;
    gap:30px;
    border-bottom:1px solid var(--border);
    padding-bottom:30px;
}

.resume-header h2{
    font-family:Poppins;
    font-size:35px;
}

.resume-header p{
    color:var(--secondary);
}

.resume-contact{
    text-align:right;
    color:var(--muted);
    font-size:13px;
}

.resume-section{
    margin-top:35px;
}

.resume-section h3{
    color:var(--secondary);
    border-bottom:1px solid var(--border);
    padding-bottom:10px;
    margin-bottom:20px;
}

.resume-item{
    margin-bottom:25px;
}

.resume-item h4{
    font-size:18px;
}

.resume-item small{
    color:var(--secondary);
}

.resume-item p,
.resume-item li{
    color:var(--muted);
    font-size:14px;
}

.resume-skills{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}

.resume-skills span{
    padding:8px 14px;
    background:rgba(6,182,212,.08);
    color:var(--secondary);
    border-radius:20px;
    font-size:13px;
}

@media(max-width:600px){
    .resume{
        padding:25px;
    }

    .resume-header{
        flex-direction:column;
    }

    .resume-contact{
        text-align:left;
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
<a href="about.php">About</a>
<a href="skills.php">Skills</a>
<a href="services.php">Services</a>
<a href="projects.php">Projects</a>
<a href="experience.php">Experience</a>
<a href="blog.php">Blog</a>
<a href="contact.php">Contact</a>
</nav>

<div class="nav-actions">

<button id="themeToggle">
<i class="fa-solid fa-moon"></i>
</button>

<button id="menuToggle" class="menu-toggle">
<i class="fa-solid fa-bars"></i>
</button>

</div>

</div>
</header>


<section class="page-hero">

<div class="container">

<p>MY PROFESSIONAL PROFILE</p>

<h1>My <span>Resume</span></h1>

<p>
A quick overview of my education, experience and skills.
</p>

<a href="assets/Hanan-Khan-CV.pdf"
class="btn btn-primary"
download>
Download CV
<i class="fa-solid fa-download"></i>
</a>

</div>

</section>


<section class="section">

<div class="container">

<div class="resume">

<div class="resume-header">

<div>

<h2>Hanan Khan</h2>

<p>Full Stack Web Developer</p>

</div>

<div class="resume-contact">

<div>your@email.com</div>
<div>Pakistan</div>
<div>+92 XXX XXXXXXX</div>

</div>

</div>


<div class="resume-section">

<h3>PROFILE</h3>

<p>
Passionate web developer focused on creating modern,
responsive and high-performance websites using
frontend and backend technologies.
</p>

</div>


<div class="resume-section">

<h3>EXPERIENCE</h3>

<div class="resume-item">

<h4>Full Stack Developer</h4>

<small>2026 — Present</small>

<p>
Developing modern web applications using PHP,
JavaScript, HTML, CSS and MySQL.
</p>

</div>


<div class="resume-item">

<h4>Frontend Developer</h4>

<small>2025 — 2026</small>

<p>
Created responsive interfaces and interactive
web experiences.
</p>

</div>

</div>


<div class="resume-section">

<h3>EDUCATION</h3>

<div class="resume-item">

<h4>Bachelor's Degree</h4>

<small>2023 — 2026</small>

<p>
University / College Name
</p>

</div>

</div>


<div class="resume-section">

<h3>SKILLS</h3>

<div class="resume-skills">

<span>HTML5</span>
<span>CSS3</span>
<span>JavaScript</span>
<span>PHP</span>
<span>MySQL</span>
<span>Git</span>
<span>GitHub</span>
<span>UI/UX</span>
<span>Responsive Design</span>

</div>

</div>


</div>

</div>

</section>


<footer class="footer">

<div class="copyright">
© 2026 Hanan Khan. All Rights Reserved.
</div>

</footer>

<script src="assets/js/script.js"></script>

</body>
</html>