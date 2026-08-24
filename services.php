<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Services | Hanan Khan</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">

<style>

.services-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
}

.service-card{
    padding:35px;
    background:var(--card);
    border:1px solid var(--border);
    border-radius:22px;
    transition:.35s;
    position:relative;
    overflow:hidden;
}

.service-card::before{
    content:"";
    position:absolute;
    width:100px;
    height:100px;
    background:var(--primary);
    filter:blur(70px);
    opacity:.25;
    right:-40px;
    top:-40px;
}

.service-card:hover{
    transform:translateY(-10px);
    border-color:var(--secondary);
}

.service-icon{
    width:65px;
    height:65px;
    display:grid;
    place-items:center;
    border-radius:17px;
    background:var(--gradient);
    font-size:27px;
    margin-bottom:25px;
}

.service-card h3{
    font-size:22px;
    margin-bottom:12px;
}

.service-card p{
    color:var(--muted);
    font-size:14px;
    margin-bottom:20px;
}

.service-card ul{
    list-style:none;
}

.service-card li{
    color:#cbd5e1;
    margin:8px 0;
    font-size:14px;
}

.service-card li i{
    color:var(--secondary);
    margin-right:8px;
}

@media(max-width:900px){
    .services-grid{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:600px){
    .services-grid{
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
<a href="services.php" class="active">Services</a>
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

<p>WHAT I DO</p>

<h1>My <span>Services</span></h1>

<p>
Professional digital solutions designed around your goals.
</p>

</div>

</section>


<section class="section">

<div class="container">

<div class="services-grid">


<div class="service-card">

<div class="service-icon">
<i class="fa-solid fa-code"></i>
</div>

<h3>Web Development</h3>

<p>
Modern and responsive websites built with clean,
scalable and maintainable code.
</p>

<ul>
<li><i class="fa-solid fa-check"></i>Responsive Design</li>
<li><i class="fa-solid fa-check"></i>Clean Code</li>
<li><i class="fa-solid fa-check"></i>Fast Performance</li>
</ul>

</div>


<div class="service-card">

<div class="service-icon">
<i class="fa-solid fa-palette"></i>
</div>

<h3>UI/UX Design</h3>

<p>
Beautiful and user-friendly interfaces designed
for an engaging digital experience.
</p>

<ul>
<li><i class="fa-solid fa-check"></i>Modern UI</li>
<li><i class="fa-solid fa-check"></i>User Experience</li>
<li><i class="fa-solid fa-check"></i>Mobile Friendly</li>
</ul>

</div>


<div class="service-card">

<div class="service-icon">
<i class="fa-solid fa-server"></i>
</div>

<h3>PHP Development</h3>

<p>
Dynamic PHP websites and backend systems with
secure database integration.
</p>

<ul>
<li><i class="fa-solid fa-check"></i>PHP/MySQL</li>
<li><i class="fa-solid fa-check"></i>Admin Panels</li>
<li><i class="fa-solid fa-check"></i>Authentication</li>
</ul>

</div>


<div class="service-card">

<div class="service-icon">
<i class="fa-solid fa-cart-shopping"></i>
</div>

<h3>E-Commerce</h3>

<p>
Complete online stores with modern product
layouts and shopping functionality.
</p>

<ul>
<li><i class="fa-solid fa-check"></i>Product Management</li>
<li><i class="fa-solid fa-check"></i>Shopping Cart</li>
<li><i class="fa-solid fa-check"></i>Order System</li>
</ul>

</div>


<div class="service-card">

<div class="service-icon">
<i class="fa-solid fa-gauge-high"></i>
</div>

<h3>Website Optimization</h3>

<p>
Improve website speed, responsiveness and
overall user experience.
</p>

<ul>
<li><i class="fa-solid fa-check"></i>Performance</li>
<li><i class="fa-solid fa-check"></i>Optimization</li>
<li><i class="fa-solid fa-check"></i>Responsive Fixes</li>
</ul>

</div>


<div class="service-card">

<div class="service-icon">
<i class="fa-solid fa-screwdriver-wrench"></i>
</div>

<h3>Website Maintenance</h3>

<p>
Keep your website updated, secure and working
smoothly over time.
</p>

<ul>
<li><i class="fa-solid fa-check"></i>Bug Fixing</li>
<li><i class="fa-solid fa-check"></i>Updates</li>
<li><i class="fa-solid fa-check"></i>Technical Support</li>
</ul>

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