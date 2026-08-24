<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Experience | Hanan Khan</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">

<style>
.experience-list{
    max-width:900px;
    margin:auto;
}

.experience-item{
    display:grid;
    grid-template-columns:180px 1fr;
    gap:35px;
    padding:35px 0;
    border-bottom:1px solid var(--border);
}

.experience-date{
    color:var(--secondary);
    font-weight:700;
}

.experience-card{
    padding:30px;
    background:var(--card);
    border:1px solid var(--border);
    border-radius:20px;
}

.experience-card h3{
    font-size:24px;
    margin-bottom:5px;
}

.experience-card h4{
    color:var(--secondary);
    font-size:14px;
    margin-bottom:15px;
}

.experience-card p{
    color:var(--muted);
}

.experience-card ul{
    margin-top:18px;
    padding-left:20px;
    color:#cbd5e1;
}

.experience-card li{
    margin:8px 0;
}

@media(max-width:650px){
    .experience-item{
        grid-template-columns:1fr;
        gap:15px;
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
<a href="experience.php" class="active">Experience</a>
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

<p>MY CAREER</p>

<h1>Work <span>Experience</span></h1>

<p>
My professional journey, responsibilities and achievements.
</p>

</div>
</section>


<section class="section">

<div class="container">

<div class="experience-list">

<div class="experience-item">

<div class="experience-date">
2026 — Present
</div>

<div class="experience-card">

<h3>Full Stack Developer</h3>

<h4>Freelance / Remote</h4>

<p>
Developing complete websites and web applications
using modern frontend and backend technologies.
</p>

<ul>
<li>Develop responsive websites.</li>
<li>Create PHP and MySQL applications.</li>
<li>Build interactive JavaScript components.</li>
<li>Optimize websites for performance.</li>
</ul>

</div>

</div>


<div class="experience-item">

<div class="experience-date">
2025 — 2026
</div>

<div class="experience-card">

<h3>Frontend Developer</h3>

<h4>Web Development Projects</h4>

<p>
Focused on creating modern user interfaces and
responsive web experiences.
</p>

<ul>
<li>Created responsive layouts.</li>
<li>Implemented animations and interactions.</li>
<li>Converted designs into websites.</li>
<li>Improved mobile usability.</li>
</ul>

</div>

</div>


<div class="experience-item">

<div class="experience-date">
2024 — 2025
</div>

<div class="experience-card">

<h3>Junior Web Developer</h3>

<h4>Personal Projects</h4>

<p>
Started professional web development by building
small websites and learning modern technologies.
</p>

<ul>
<li>Built HTML/CSS websites.</li>
<li>Learned JavaScript.</li>
<li>Started PHP and MySQL development.</li>
<li>Created personal projects.</li>
</ul>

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