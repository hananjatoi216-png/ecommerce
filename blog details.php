<?php

$id = $_GET['id'] ?? 1;

$posts = [

1 => [
'title' => 'How to Build a Modern Portfolio Website',
'category' => 'WEB DEVELOPMENT',
'date' => 'August 2026',
'icon' => 'fa-html5'
],

2 => [
'title' => 'Useful JavaScript Techniques for Beginners',
'category' => 'JAVASCRIPT',
'date' => 'August 2026',
'icon' => 'fa-js'
],

3 => [
'title' => 'Building Dynamic Websites with PHP',
'category' => 'PHP',
'date' => 'August 2026',
'icon' => 'fa-php'
]

];

$post = $posts[$id] ?? $posts[1];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($post['title']) ?></title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">

<style>

.article{
    max-width:850px;
    margin:auto;
}

.article-cover{
    height:350px;
    border-radius:25px;
    background:linear-gradient(135deg,#111827,#312e81);
    display:grid;
    place-items:center;
    font-size:90px;
    color:var(--secondary);
    margin-bottom:35px;
}

.article-meta{
    color:var(--secondary);
    font-size:13px;
    font-weight:700;
    margin-bottom:15px;
}

.article h1{
    font-family:Poppins;
    font-size:clamp(35px,6vw,60px);
    line-height:1.2;
    margin-bottom:25px;
}

.article-content{
    color:#cbd5e1;
    font-size:16px;
}

.article-content h2{
    color:white;
    margin:35px 0 12px;
}

.article-content p{
    margin-bottom:20px;
}

.article-content ul{
    margin:20px 0;
    padding-left:25px;
}

.article-content li{
    margin:8px 0;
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

<p><?= htmlspecialchars($post['category']) ?></p>

<h1>Blog <span>Article</span></h1>

</div>

</section>


<section class="section">

<div class="container">

<article class="article">

<div class="article-cover">

<i class="fa-brands <?= htmlspecialchars($post['icon']) ?>"></i>

</div>

<div class="article-meta">
<?= htmlspecialchars($post['category']) ?> •
<?= htmlspecialchars($post['date']) ?>
</div>

<h1><?= htmlspecialchars($post['title']) ?></h1>


<div class="article-content">

<p>
Building a professional website requires more than
just writing code. A successful website should have
a clear structure, attractive design, good performance
and an excellent user experience.
</p>

<h2>Start With a Clear Structure</h2>

<p>
Before writing the code, decide what pages your
website needs and how visitors will navigate between
them.
</p>

<ul>
<li>Home page</li>
<li>About page</li>
<li>Services</li>
<li>Portfolio</li>
<li>Blog</li>
<li>Contact</li>
</ul>

<h2>Focus on Responsive Design</h2>

<p>
Your website should work smoothly on desktop,
tablet and mobile devices. Use flexible layouts,
responsive typography and mobile navigation.
</p>

<h2>Keep the Interface Simple</h2>

<p>
A premium website does not need unnecessary elements.
Use consistent spacing, typography, colors and
visual hierarchy.
</p>

<h2>Conclusion</h2>

<p>
The best portfolio websites combine strong content,
good design and reliable functionality. Keep improving
your website as your skills and projects grow.
</p>

</div>

</article>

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