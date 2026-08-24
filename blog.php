<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Blog | Hanan Khan</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">

<style>

.blog-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
}

.blog-card{
    overflow:hidden;
    background:var(--card);
    border:1px solid var(--border);
    border-radius:20px;
    transition:.3s;
}

.blog-card:hover{
    transform:translateY(-8px);
}

.blog-image{
    height:210px;
    display:grid;
    place-items:center;
    font-size:55px;
    background:linear-gradient(135deg,#111827,#312e81);
}

.blog-content{
    padding:25px;
}

.blog-meta{
    color:var(--secondary);
    font-size:12px;
    margin-bottom:10px;
}

.blog-content h3{
    font-size:21px;
    margin-bottom:10px;
}

.blog-content p{
    color:var(--muted);
    font-size:14px;
    margin-bottom:18px;
}

.blog-content a{
    color:var(--secondary);
    font-weight:700;
}

@media(max-width:900px){
    .blog-grid{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:600px){
    .blog-grid{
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
<a href="blog.php" class="active">Blog</a>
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

<p>MY ARTICLES</p>

<h1>Latest <span>Blog Posts</span></h1>

<p>
Articles, tutorials and thoughts about web development.
</p>

</div>

</section>


<section class="section">

<div class="container">

<div class="blog-grid">


<article class="blog-card">

<div class="blog-image">
<i class="fa-brands fa-html5"></i>
</div>

<div class="blog-content">

<div class="blog-meta">
WEB DEVELOPMENT • 5 MIN READ
</div>

<h3>How to Build a Modern Portfolio Website</h3>

<p>
Learn the essential elements required to create
a professional developer portfolio.
</p>

<a href="blog-details.php?id=1">
Read Article
<i class="fa-solid fa-arrow-right"></i>
</a>

</div>

</article>


<article class="blog-card">

<div class="blog-image">
<i class="fa-brands fa-js"></i>
</div>

<div class="blog-content">

<div class="blog-meta">
JAVASCRIPT • 6 MIN READ
</div>

<h3>Useful JavaScript Techniques for Beginners</h3>

<p>
Explore practical JavaScript concepts that can
make your websites more interactive.
</p>

<a href="blog-details.php?id=2">
Read Article
<i class="fa-solid fa-arrow-right"></i>
</a>

</div>

</article>


<article class="blog-card">

<div class="blog-image">
<i class="fa-brands fa-php"></i>
</div>

<div class="blog-content">

<div class="blog-meta">
PHP • 7 MIN READ
</div>

<h3>Building Dynamic Websites with PHP</h3>

<p>
Understand how PHP and MySQL work together
to create dynamic web applications.
</p>

<a href="blog-details.php?id=3">
Read Article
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

</body>
</html>