<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Education | Hanan Khan</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">

<style>

.education-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:25px;
}

.education-card{
    padding:30px;
    background:var(--card);
    border:1px solid var(--border);
    border-radius:20px;
    transition:.3s;
}

.education-card:hover{
    transform:translateY(-7px);
    border-color:var(--secondary);
}

.education-icon{
    width:60px;
    height:60px;
    display:grid;
    place-items:center;
    border-radius:15px;
    background:var(--gradient);
    font-size:25px;
    margin-bottom:20px;
}

.education-card span{
    color:var(--secondary);
    font-size:13px;
    font-weight:700;
}

.education-card h3{
    font-size:23px;
    margin:8px 0;
}

.education-card h4{
    color:#cbd5e1;
    font-size:14px;
}

.education-card p{
    color:var(--muted);
    margin-top:15px;
}

.certifications{
    margin-top:80px;
}

@media(max-width:700px){
    .education-grid{
        grid-template-columns:1fr;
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
<a href="education.php" class="active">Education</a>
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

<p>MY ACADEMIC JOURNEY</p>

<h1>Education & <span>Certifications</span></h1>

<p>
My education, courses and professional learning journey.
</p>

</div>

</section>


<section class="section">

<div class="container">

<div class="education-grid">

<div class="education-card">

<div class="education-icon">
<i class="fa-solid fa-graduation-cap"></i>
</div>

<span>2023 — 2026</span>

<h3>Bachelor's Degree</h3>

<h4>University / College Name</h4>

<p>
Studied computer science, programming, software
development and modern computing technologies.
</p>

</div>


<div class="education-card">

<div class="education-icon">
<i class="fa-solid fa-school"></i>
</div>

<span>2021 — 2023</span>

<h3>Intermediate / College</h3>

<h4>College Name</h4>

<p>
Developed a strong foundation in computer science,
mathematics and analytical problem solving.
</p>

</div>


<div class="education-card">

<div class="education-icon">
<i class="fa-solid fa-book"></i>
</div>

<span>2021</span>

<h3>Web Development Course</h3>

<h4>Online Learning</h4>

<p>
Learned HTML, CSS, JavaScript, PHP and database
development through practical projects.
</p>

</div>


<div class="education-card">

<div class="education-icon">
<i class="fa-solid fa-certificate"></i>
</div>

<span>2025</span>

<h3>Professional Certification</h3>

<h4>Web Development</h4>

<p>
Completed professional training focused on
modern website development.
</p>

</div>

</div>


<div class="certifications">

<div class="section-heading center">

<p>CERTIFICATES</p>

<h2>Professional <span>Achievements</span></h2>

</div>

<div class="skills-grid">

<div class="skill-card">
<i class="fa-solid fa-certificate skill-icon"></i>
<h3>Web Development</h3>
<p>Professional Certificate</p>
</div>

<div class="skill-card">
<i class="fa-solid fa-code skill-icon"></i>
<h3>JavaScript</h3>
<p>Programming Certificate</p>
</div>

<div class="skill-card">
<i class="fa-solid fa-database skill-icon"></i>
<h3>Database Development</h3>
<p>MySQL Certificate</p>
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