<?php

require_once "config/database.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (
        empty($name) ||
        empty($email) ||
        empty($subject) ||
        empty($message)
    ) {

        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        try {

            $stmt = $pdo->prepare(
                "INSERT INTO messages
                (name, email, subject, message)
                VALUES
                (:name, :email, :subject, :message)"
            );

            $stmt->execute([
                ":name" => $name,
                ":email" => $email,
                ":subject" => $subject,
                ":message" => $message
            ]);

            $success =
                "Your message has been sent successfully!";

        } catch (PDOException $e) {

            $error =
                "Something went wrong. Please try again.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Contact | Hanan Khan</title>

<link
href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet"
href="assets/css/style.css">


<style>

.contact-grid {

display:grid;

grid-template-columns:
0.8fr 1.2fr;

gap:30px;

}


.contact-info {

display:flex;

flex-direction:column;

gap:18px;

}


.contact-card {

padding:25px;

background:var(--card);

border:1px solid var(--border);

border-radius:20px;

display:flex;

gap:18px;

align-items:center;

}


.contact-icon {

width:55px;

height:55px;

display:grid;

place-items:center;

background:var(--gradient);

border-radius:15px;

font-size:22px;

}


.contact-card h4 {

margin-bottom:5px;

}


.contact-card p {

color:var(--muted);

font-size:14px;

}


.contact-form {

background:var(--card);

border:1px solid var(--border);

padding:35px;

border-radius:25px;

}


.form-row {

display:grid;

grid-template-columns:1fr 1fr;

gap:18px;

}


.form-group {

margin-bottom:18px;

}


.form-group label {

display:block;

font-size:13px;

font-weight:600;

margin-bottom:8px;

}


.form-group input,
.form-group textarea {

width:100%;

padding:14px 16px;

background:#0b101a;

border:1px solid var(--border);

border-radius:12px;

color:white;

outline:none;

font-family:inherit;

transition:.3s;

}


.form-group input:focus,
.form-group textarea:focus {

border-color:var(--secondary);

box-shadow:
0 0 0 3px rgba(6,182,212,.08);

}


.form-group textarea {

height:160px;

resize:vertical;

}


.alert {

padding:14px 18px;

border-radius:12px;

margin-bottom:20px;

font-size:14px;

}


.success {

background:rgba(34,197,94,.1);

border:1px solid rgba(34,197,94,.3);

color:#86efac;

}


.error {

background:rgba(239,68,68,.1);

border:1px solid rgba(239,68,68,.3);

color:#fca5a5;

}


@media(max-width:800px) {

.contact-grid {

grid-template-columns:1fr;

}

}


@media(max-width:600px) {

.form-row {

grid-template-columns:1fr;

}

.contact-form {

padding:22px;

}

}

</style>

</head>


<body>


<header class="navbar">

<div class="container nav-container">


<a href="index.php" class="logo">
H<span>K</span>.
</a>


<nav id="navMenu">

<a href="index.php">Home</a>

<a href="about.php">About</a>

<a href="skills.php">Skills</a>

<a href="services.php">Services</a>

<a href="projects.php">Projects</a>

<a href="experience.php">Experience</a>

<a href="blog.php">Blog</a>

<a href="contact.php"
class="active">
Contact
</a>

</nav>


<div class="nav-actions">

<button id="themeToggle">

<i class="fa-solid fa-moon"></i>

</button>


<button
id="menuToggle"
class="menu-toggle">

<i class="fa-solid fa-bars"></i>

</button>

</div>


</div>

</header>


<section class="page-hero">

<div class="container">

<p>LET'S CONNECT</p>

<h1>Get In <span>Touch</span></h1>

<p>

Have a project idea or want to work together?

Send me a message.

</p>

</div>

</section>


<section class="section">


<div class="container">


<div class="contact-grid">


<!-- CONTACT INFORMATION -->

<div class="contact-info">


<div class="contact-card">

<div class="contact-icon">

<i class="fa-solid fa-envelope"></i>

</div>

<div>

<h4>Email</h4>

<p>
your@email.com
</p>

</div>

</div>


<div class="contact-card">

<div class="contact-icon">

<i class="fa-solid fa-phone"></i>

</div>

<div>

<h4>Phone</h4>

<p>
+92 XXX XXXXXXX
</p>

</div>

</div>


<div class="contact-card">

<div class="contact-icon">

<i class="fa-solid fa-location-dot"></i>

</div>

<div>

<h4>Location</h4>

<p>
Pakistan
</p>

</div>

</div>


<div class="contact-card">

<div class="contact-icon">

<i class="fa-solid fa-clock"></i>

</div>

<div>

<h4>Availability</h4>

<p>
Available for freelance projects
</p>

</div>

</div>


</div>


<!-- FORM -->

<div class="contact-form">


<?php if ($success): ?>

<div class="alert success">

<i class="fa-solid fa-circle-check"></i>

<?= htmlspecialchars($success) ?>

</div>

<?php endif; ?>


<?php if ($error): ?>

<div class="alert error">

<i class="fa-solid fa-circle-exclamation"></i>

<?= htmlspecialchars($error) ?>

</div>

<?php endif; ?>


<form method="POST"
action="contact.php">


<div class="form-row">


<div class="form-group">

<label for="name">
Your Name
</label>

<input
type="text"
id="name"
name="name"
placeholder="Enter your name"
required>

</div>


<div class="form-group">

<label for="email">
Email Address
</label>

<input
type="email"
id="email"
name="email"
placeholder="Enter your email"
required>

</div>


</div>


<div class="form-group">

<label for="subject">
Subject
</label>

<input
type="text"
id="subject"
name="subject"
placeholder="What is this about?"
required>

</div>


<div class="form-group">

<label for="message">
Message
</label>

<textarea
id="message"
name="message"
placeholder="Tell me about your project..."
required></textarea>

</div>


<button
type="submit"
class="btn btn-primary">

Send Message

<i class="fa-solid fa-paper-plane"></i>

</button>


</form>


</div>


</div>


</div>

</section>


<footer class="footer">


<div class="container footer-grid">


<div>

<a href="index.php"
class="logo">

H<span>K</span>.

</a>

<p>

Building modern digital experiences
with creativity and clean code.

</p>

</div>


<div>

<h4>Quick Links</h4>

<a href="index.php">Home</a>

<a href="about.php">About</a>

<a href="projects.php">Projects</a>

<a href="contact.php">Contact</a>

</div>


<div>

<h4>Social</h4>

<div class="footer-social">

<a href="#">
<i class="fa-brands fa-github"></i>
</a>

<a href="#">
<i class="fa-brands fa-linkedin-in"></i>
</a>

<a href="#">
<i class="fa-brands fa-facebook-f"></i>
</a>

<a href="#">
<i class="fa-brands fa-instagram"></i>
</a>

</div>

</div>


</div>


<div class="copyright">

© 2026 Hanan Khan.
All Rights Reserved.

</div>


</footer>


<script src="assets/js/script.js"></script>

</body>

</html>