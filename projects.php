<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Projects | Hanan Khan</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">

<style>

.filter-buttons{
    display:flex;
    justify-content:center;
    gap:10px;
    flex-wrap:wrap;
    margin-bottom:40px;
}

.filter-btn{
    padding:10px 18px;
    border:1px solid var(--border);
    background:var(--card);
    color:var(--muted);
    border-radius:30px;
    cursor:pointer;
    transition:.3s;
}

.filter-btn.active,
.filter-btn:hover{
    background:var(--gradient);
    color:white;
}

.project-detail-link{
    display:inline-flex;
    align-items:center;
    gap:8px;
    margin-top:10px;
    color:var(--secondary);
    font-weight:700;
}

.project-card.hide{
    display:none;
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
<a href="projects.php" class="active">Projects</a>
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

<p>MY PORTFOLIO</p>

<h1>Featured <span>Projects</span></h1>

<p>
A collection of projects built with creativity,
technology and attention to detail.
</p>

</div>

</section>


<section class="section">

<div class="container">


<div class="filter-buttons">

<button class="filter-btn active" data-filter="all">
All
</button>

<button class="filter-btn" data-filter="web">
Web
</button>

<button class="filter-btn" data-filter="php">
PHP
</button>

<button class="filter-btn" data-filter="javascript">
JavaScript
</button>

<button class="filter-btn" data-filter="design">
UI/UX
</button>

</div>


<div class="projects-grid">


<article class="project-card" data-category="web php">

<div class="project-image project-one">
<i class="fa-solid fa-cart-shopping"></i>
</div>

<div class="project-content">

<div class="project-tags">
<span>PHP</span>
<span>MySQL</span>
<span>JavaScript</span>
</div>

<h3>E-Commerce Platform</h3>

<p>
A complete online shopping website with
products, categories and user functionality.
</p>

<a href="#" class="project-detail-link">
View Details
<i class="fa-solid fa-arrow-right"></i>
</a>

</div>

</article>


<article class="project-card" data-category="web javascript">

<div class="project-image project-two">
<i class="fa-solid fa-chart-pie"></i>
</div>

<div class="project-content">

<div class="project-tags">
<span>HTML</span>
<span>CSS</span>
<span>JS</span>
</div>

<h3>Analytics Dashboard</h3>

<p>
Interactive dashboard with statistics,
charts and responsive components.
</p>

<a href="#" class="project-detail-link">
View Details
<i class="fa-solid fa-arrow-right"></i>
</a>

</div>

</article>


<article class="project-card" data-category="design javascript">

<div class="project-image project-three">
<i class="fa-solid fa-mobile-screen-button"></i>
</div>

<div class="project-content">

<div class="project-tags">
<span>UI/UX</span>
<span>JavaScript</span>
</div>

<h3>Mobile App Website</h3>

<p>
Modern landing page designed for a mobile
application with interactive elements.
</p>

<a href="#" class="project-detail-link">
View Details
<i class="fa-solid fa-arrow-right"></i>
</a>

</div>

</article>


<article class="project-card" data-category="php">

<div class="project-image project-one">
<i class="fa-solid fa-user-shield"></i>
</div>

<div class="project-content">

<div class="project-tags">
<span>PHP</span>
<span>MySQL</span>
</div>

<h3>Admin Management System</h3>

<p>
Secure PHP administration system with
authentication and database management.
</p>

<a href="#" class="project-detail-link">
View Details
<i class="fa-solid fa-arrow-right"></i>
</a>

</div>

</article>


<article class="project-card" data-category="web design">

<div class="project-image project-two">
<i class="fa-solid fa-building"></i>
</div>

<div class="project-content">

<div class="project-tags">
<span>HTML</span>
<span>CSS</span>
<span>UI/UX</span>
</div>

<h3>Business Website</h3>

<p>
Premium corporate website designed to
present a modern business identity.
</p>

<a href="#" class="project-detail-link">
View Details
<i class="fa-solid fa-arrow-right"></i>
</a>

</div>

</article>


<article class="project-card" data-category="javascript">

<div class="project-image project-three">
<i class="fa-solid fa-gamepad"></i>
</div>

<div class="project-content">

<div class="project-tags">
<span>JavaScript</span>
<span>HTML</span>
</div>

<h3>Interactive Web App</h3>

<p>
Interactive browser application with
dynamic JavaScript functionality.
</p>

<a href="#" class="project-detail-link">
View Details
<i class="fa-solid fa-arrow-right"></i>
</a>

</div>

</article>


</div>

</div>

</section>


<footer class="footer">

<div class="copyright">
© 2026 Hanan Khan. All Rights Reserved.
</div>

</footer>


<script src="assets/js/script.js"></script>

<script>

const filterButtons =
document.querySelectorAll(".filter-btn");

const projects =
document.querySelectorAll(".project-card");


filterButtons.forEach(button => {

button.addEventListener("click", () => {

filterButtons.forEach(btn =>
btn.classList.remove("active")
);

button.classList.add("active");

const filter =
button.dataset.filter;


projects.forEach(project => {

const category =
project.dataset.category;

if(
filter === "all" ||
category.includes(filter)
){

project.classList.remove("hide");

}else{

project.classList.add("hide");

}

});

});

});

</script>

</body>
</html>