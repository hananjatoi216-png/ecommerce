<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Skills | Hanan Khan</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">

<style>

.skills-page{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
}

.skill-box{
    padding:30px;
    background:var(--card);
    border:1px solid var(--border);
    border-radius:20px;
    transition:.3s;
}

.skill-box:hover{
    transform:translateY(-8px);
    border-color:var(--secondary);
}

.skill-title{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:18px;
}

.skill-title i{
    font-size:35px;
    color:var(--secondary);
}

.skill-title span{
    color:var(--muted);
}

.skill-progress{
    height:8px;
    background:rgba(255,255,255,.08);
    border-radius:20px;
    overflow:hidden;
}

.skill-progress span{
    display:block;
    height:100%;
    background:var(--gradient);
    border-radius:20px;
}

@media(max-width:900px){
    .skills-page{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:600px){
    .skills-page{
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
<a href="skills.php" class="active">Skills</a>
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

<p>MY EXPERTISE</p>

<h1>My <span>Skills</span></h1>

<p>
Technologies and tools I use to create modern digital products.
</p>

</div>

</section>


<section class="section">

<div class="container">

<div class="skills-page">


<div class="skill-box">

<div class="skill-title">

<div>
<i class="fa-brands fa-html5"></i>
<h3>HTML5</h3>
</div>

<span>95%</span>

</div>

<div class="skill-progress">
<span style="width:95%"></span>
</div>

</div>


<div class="skill-box">

<div class="skill-title">

<div>
<i class="fa-brands fa-css3-alt"></i>
<h3>CSS3</h3>
</div>

<span>90%</span>

</div>

<div class="skill-progress">
<span style="width:90%"></span>
</div>

</div>


<div class="skill-box">

<div class="skill-title">

<div>
<i class="fa-brands fa-js"></i>
<h3>JavaScript</h3>
</div>

<span>85%</span>

</div>

<div class="skill-progress">
<span style="width:85%"></span>
</div>

</div>


<div class="skill-box">

<div class="skill-title">

<div>
<i class="fa-brands fa-php"></i>
<h3>PHP</h3>
</div>

<span>82%</span>

</div>

<div class="skill-progress">
<span style="width:82%"></span>
</div>

</div>


<div class="skill-box">

<div class="skill-title">

<div>
<i class="fa-solid fa-database"></i>
<h3>MySQL</h3>
</div>

<span>80%</span>

</div>

<div class="skill-progress">
<span style="width:80%"></span>
</div>

</div>


<div class="skill-box">

<div class="skill-title">

<div>
<i class="fa-brands fa-git-alt"></i>
<h3>Git & GitHub</h3>
</div>

<span>78%</span>

</div>

<div class="skill-progress">
<span style="width:78%"></span>
</div>

</div>


<div class="skill-box">

<div class="skill-title">

<div>
<i class="fa-brands fa-figma"></i>
<h3>UI/UX Design</h3>
</div>

<span>75%</span>

</div>

<div class="skill-progress">
<span style="width:75%"></span>
</div>

</div>


<div class="skill-box">

<div class="skill-title">

<div>
<i class="fa-solid fa-mobile-screen"></i>
<h3>Responsive Design</h3>
</div>

<span>92%</span>

</div>

<div class="skill-progress">
<span style="width:92%"></span>
</div>

</div>


<div class="skill-box">

<div class="skill-title">

<div>
<i class="fa-solid fa-code"></i>
<h3>Problem Solving</h3>
</div>

<span>88%</span>

</div>

<div class="skill-progress">
<span style="width:88%"></span>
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