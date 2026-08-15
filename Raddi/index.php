<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>RADDI - Turn Waste Paper Into Cash</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="style.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script defer src="script.js"></script>
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">

<div class="logo">
<img src="logo.png" alt="RADDI Logo">
<span>RADDI</span>
</div>

<nav>
<ul>
<li><a href="#home">Home</a></li>
<li><a href="#how">How It Works</a></li>
<li><a href="#">Sell Now</a></li>
<li><a href="#contact">Contact</a></li>
</ul>
</nav>

<div class="nav-buttons">

<?php if(isset($_SESSION['user'])) { ?>

<div class="profile-menu">
👤 <?php echo $_SESSION['user']; ?>

<div class="dropdown">
<a href="admin.php">Dashboard</a>
<a href="logout.php">Logout</a>
</div>

</div>

<?php } else { ?>

<button class="login" onclick="location.href='login.html'">Login</button>
<button class="signup" onclick="location.href='signup.html'">Sign Up</button>

<?php } ?>

</div>

</header>

<!-- HERO -->
<section class="hero" id="home">

<div class="hero-left">

<p class="badge">Eco-Friendly Solution</p>

<h1>
Turn Your Waste<br>
Paper into <span>Cash</span>
</h1>

<p class="description">
Sell newspapers, books and scrap paper easily with RADDI.
Get instant quotes, free pickup, and earn money while helping the planet.
</p>

<div class="hero-buttons">

<button class="secondary-btn" onclick="openForm()">
Sell Now
</button>

</div>

<div class="stats">

<div>
<h2>50K+</h2>
<p>Active Users</p>
</div>

<div>
<h2>2M+</h2>
<p>Kg Recycled</p>
</div>

<div>
<h2>₹4Cr+</h2>
<p>Paid Out</p>
</div>

</div>

</div>


<div class="hero-right">

<div class="price-card">

<h3>Recycling Made Easy</h3>

<div class="item">
<span>Newspapers (10kg)</span>
<span>₹200</span>
</div>

<div class="item">
<span>Books (5kg)</span>
<span>₹150</span>
</div>

<div class="item">
<span>Magazines (8kg)</span>
<span>₹224</span>
</div>

<hr>

<div class="total">
<strong>Total Earnings</strong>
<strong id="total">₹574</strong>
</div>

</div>

</div>

</section>


<!-- HOW IT WORKS -->
<section class="how" id="how">

<h2>How It Works</h2>

<p>Getting started with RADDI is simple.</p>

<div class="steps">

<div class="step">
<h3>1. Add Details</h3>
<p>Tell us about your recyclable materials.</p>
</div>

<div class="step">
<h3>2. Get Price Estimate</h3>
<p>Receive an instant price quote.</p>
</div>

<div class="step">
<h3>3. Schedule Pickup</h3>
<p>Choose a convenient time for pickup.</p>
</div>

</div>

</section>


<!-- WHY CHOOSE -->
<section class="why">

<h2>Why Choose RADDI?</h2>

<div class="features">

<div class="feature">
<h3>Instant Price Estimate</h3>
<p>Get real-time pricing in seconds.</p>
</div>

<div class="feature">
<h3>Free Pickup Service</h3>
<p>We come to you.</p>
</div>

<div class="feature">
<h3>Eco-Friendly Recycling</h3>
<p>Help reduce waste.</p>
</div>

</div>

</section>


<!-- CTA -->
<section class="cta">

<h2>Ready to Start Earning?</h2>

<button class="primary-btn" onclick="openForm()">
Get Started Now
</button>

</section>


<!-- POPUP FORM -->
<div id="sellPopup" class="popup">

<div class="popup-box">

<span class="close-btn" onclick="closeForm()">&times;</span>

<h2>Book Pickup</h2>

<form action="sell.php" method="POST">

<input type="text" name="name" placeholder="Enter Name" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<textarea name="address" placeholder="Pickup Address"></textarea>

<input type="number" name="weight" placeholder="Paper Weight (kg)">

<button type="submit" class="primary-btn">Submit Request</button>

</form>
</div>
</div>

<!-- FOOTER -->
<footer id="contact">

<div class="footer-content">

<div>
<h3>RADDI</h3>
<p>Turn waste paper into money while helping the planet.</p>

<div class="social-icons">
<a href="#"><i class="fab fa-instagram"></i></a>
<a href="#"><i class="fab fa-linkedin"></i></a>
<a href="#"><i class="fab fa-whatsapp"></i></a>
<a href="#"><i class="fas fa-envelope"></i></a>
</div>

</div>

<div>
<h4>Quick Links</h4>
<p>Home</p>
<p>How It Works</p>
<p>Sell Now</p>
<p>Contact</p>
</div>

<div>
<h4>Services</h4>
<p>Paper Recycling</p>
<p>Book Recycling</p>
<p>Magazine Recycling</p>
</div>

<div>
<h4>Contact</h4>
<p>support@raddi.com</p>
<p>+91 80109 61788</p>
<p>Goa, India</p>
</div>

</div>

<p class="copyright">
© 2026 RADDI. All rights reserved.
</p>

</footer>
</body>
</html>