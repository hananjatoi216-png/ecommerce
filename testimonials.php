<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Testimonials | Hanan Khan</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">

<style>

.testimonial-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
}

.testimonial{
    padding:30px;
    background:var(--card);
    border:1px solid var(--border);
    border-radius:20px;
    position:relative;
}

.quote{
    font-size:35px;
    color:var(--secondary);
}

.stars{
    color:#facc15;
    margin:15px 0;
}

.testimonial p{
    color:var(--muted);
    font-size:14px;
}

.client{
    display:flex;
    align-items:center;
    gap:12px;
    margin-top:25px;
}

.client-avatar{
    width:48px;
    height:48px;
    display:grid;
    place-items:center;
    border-radius:50%;
    background:var(--gradient);
}

.client h4{
    font-size:15px;
}

.client span{
    color:var(--muted);
    font-size:12px;
}

@media(max-width:900px){
    .testimonial-grid{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:600px){
    .testimonial-grid{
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

<p>CLIENT FEEDBACK</p>

<h1>What People <span>Say</span></h1>

<p>
Feedback and experiences from clients and collaborators.
</p>

</div>

</section>


<section class="section">

<div class="container">

<div class="testimonial-grid">


<div class="testimonial">

<div class="quote">
<i class="fa-solid fa-quote-left"></i>
</div>

<div class="stars">
★★★★★
</div>

<p>
"Excellent work and great attention to detail.
The website looks modern and works perfectly
on mobile devices."
</p>

<div class="client">

<div class="client-avatar">
<i class="fa-solid fa-user"></i>
</div>

<div>
<h4>Ahmed R.</h4>
<span>Business Owner</span>
</div>

</div>

</div>


<div class="testimonial">

<div class="quote">
<i class="fa-solid fa-quote-left"></i>
</div>

<div class="stars">
★★★★★
</div>

<p>
"Very professional development work. The final
result was clean, fast and exactly what we needed."
</p>

<div class="client">

<div class="client-avatar">
<i class="fa-solid fa-user"></i>
</div>

<div>
<h4>Usman K.</h4>
<span>Entrepreneur</span>
</div>

</div>

</div>


<div class="testimonial">

<div class="quote">
<i class="fa-solid fa-quote-left"></i>
</div>

<div class="stars">
★★★★★
</div>

<p>
"Great communication and creative ideas.
The project was completed with a professional
and modern design."
</p>

<div class="client">

<div class="client-avatar">
<i class="fa-solid fa-user"></i>
</div>

<div>
<h4>Ali H.</h4>
<span>Project Manager</span>
</div>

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