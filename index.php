<?php
// index.php - Zaika | Taste of Lahore - Home Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Zaika | Taste of Lahore</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ===== NAVBAR WITH HAMBURGER ===== -->
<nav class="navbar">
  <a href="index.php" class="logo-box">
    <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=100" alt="Zaika Logo" class="logo-img">
    <span>Zaika <b>- Taste of Lahore</b></span>
  </a>
  <div class="hamburger" onclick="toggleMenu()">
    <span></span><span></span><span></span>
  </div>
  <ul class="nav-links" id="navLinks">
    <li><a href="index.php" class="active">Home</a></li>
    <li><a href="menu.php">Menu</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="order.php">Order Now</a></li>
    <li><a href="booking.php">Booking</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="reviews.php">Reviews</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="login.php" class="login-btn">Login</a></li>
    <li><a href="register.php" class="login-btn">Register</a></li>
    <li><a href="admin.php" class="login-btn">Admin</a></li>
  </ul>
</nav>

<!-- ===== HERO ===== -->
<header class="hero">
  <div class="hero-text">
    <p class="tag">⭐ 4.9 Rated | Lahore's Best Restaurant</p>
    <h1>Taste The Best <span>Food</span><br>In Lahore</h1>
    <p>Authentic Pakistani taste, fresh ingredients, fast delivery. Breakfast, Lunch & Dinner - sab kuch ek hi jagah - Zaika me.</p>
    <div class="hero-btns">
      <a href="menu.php" class="btn-gold">View Full Menu 🍽️</a>
      <a href="order.php" class="btn-white">Order Now →</a>
    </div>
    <div class="hero-stats">
      <div><b>34+</b><br>Dishes</div>
      <div><b>10k+</b><br>Happy Customers</div>
      <div><b>30 min</b><br>Fast Delivery</div>
    </div>
  </div>
  <div class="hero-img">
    <img src="https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=800" alt="Biryani">
  </div>
</header>

<!-- ===== POPULAR DISHES - Click = Detail Page ===== -->
<section class="popular">
  <h2>🔥 Most Popular Dishes</h2>
  <p class="sub">Kisi bhi dish pe click karo, uski detail dekho</p>
  <div class="cards">
    <a href="dish.php?id=1" class="card-link"><div class="card">
      <img src="https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=600" alt="Biryani">
      <h3>Chicken Biryani</h3><p>Spicy, aromatic, Lahore special</p>
      <div class="price"><b>Rs 450</b><span class="view-btn">View Details →</span></div>
    </div></a>
    <a href="dish.php?id=2" class="card-link"><div class="card">
      <img src="data:image/jpeg;base64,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" alt="Karahi">
      <h3>Chicken Karahi</h3><p>Desi ghee, fresh masala</p>
      <div class="price"><b>Rs 950</b><span class="view-btn">View Details →</span></div>
    </div></a>
    <a href="dish.php?id=3" class="card-link"><div class="card">
      <img src="https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?w=600" alt="Kebab">
      <h3>Seekh Kebab</h3><p>Smoky BBQ with chutney</p>
      <div class="price"><b>Rs 650</b><span class="view-btn">View Details →</span></div>
    </div></a>
    <a href="dish.php?id=4" class="card-link"><div class="card">
      <img src="https://media.istockphoto.com/id/1974911344/photo/nihari-or-beef-shank-stew-is-indian-beef-stew-with-large-chunks-of-beef-shanks-in-a-gravy.webp?a=1&b=1&s=612x612&w=0&k=20&c=cxrCV-R3rTl_KE9l1IMcHHEEYBkQ-V7GoRENIgigDAo=" alt="Nihari">
      <h3>Beef Nihari</h3><p>Slow cooked, desi taste</p>
      <div class="price"><b>Rs 650</b><span class="view-btn">View Details →</span></div>
    </div></a>
    <a href="dish.php?id=5" class="card-link"><div class="card">
      <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=600" alt="BBQ">
      <h3>BBQ Platter</h3><p>Malai boti, tikka, kebab</p>
      <div class="price"><b>Rs 1850</b><span class="view-btn">View Details →</span></div>
    </div></a>
    <a href="dish.php?id=6" class="card-link"><div class="card">
      <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600" alt="Burger">
      <h3>Zinger Burger</h3><p>Crispy, cheesy, spicy</p>
      <div class="price"><b>Rs 650</b><span class="view-btn">View Details →</span></div>
    </div></a>
  </div>
  <center><a href="menu.php" class="btn-gold">See All 34 Dishes →</a></center>
</section>

<!-- ===== CHEF SECTION ===== -->
<section class="chef">
  <div class="chef-img">
    <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=600" alt="Chef Ahmed Khan">
  </div>
  <div class="chef-text">
    <p class="tag">👨‍🍳 Meet Our Chef</p>
    <h2>Chef Ahmed Khan</h2>
    <h4>Head Chef | 15+ Years Experience</h4>
    <p>Chef Ahmed ne Lahore, Karachi aur Dubai ke top restaurants me kaam kiya hai. Unka special hai Biryani, Karahi aur BBQ. Unka kehna hai: "Khana sirf pait nahi, dil bhi khush kare."</p>
    <ul>
      <li>✅ Master in Pakistani & BBQ Cuisine</li>
      <li>✅ 15 Years Experience</li>
      <li>✅ 100% Halal & Fresh Ingredients</li>
    </ul>
    <a href="about.php" class="btn-gold">More About Chef →</a>
  </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="testimonials">
  <h2>💬 What Our Customers Say</h2>
  <div class="testi-cards">
    <div class="testi"><p>"Biryani to itni mazedar thi ke dobara order kiya. Delivery bhi 25 min me aa gayi!"</p><b>- Ayesha R. ⭐⭐⭐⭐⭐</b><span>Lahore</span></div>
    <div class="testi"><p>"Family ke sath dinner kiya, BBQ Platter best tha. Staff bhi bohat acha tha."</p><b>- Hamza K. ⭐⭐⭐⭐⭐</b><span>Gulberg</span></div>
    <div class="testi"><p>"Nihari ka taste bilkul ammi ke hath jaisa. Ab har Sunday yahin se order hota hai."</p><b>- Fatima S. ⭐⭐⭐⭐⭐</b><span>Model Town</span></div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
  <div class="footer-grid">
    <div>
      <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=100" class="footer-logo" alt="Zaika Logo">
      <p>Zaika - Lahore ka sab se pasandeeda restaurant. Fresh, Halal aur mazedar khana - rozana.</p>
      <p>📍 Main Gulberg, Lahore<br>📞 0300-1234567<br>✉️ info@zaika.com</p>
    </div>
    <div><h4>Quick Links</h4><a href="menu.php">Menu</a><br><a href="order.php">Order Now</a><br><a href="booking.php">Table Booking</a><br><a href="reviews.php">Reviews</a></div>
    <div><h4>Opening Hours</h4><p>Breakfast: 7 AM - 11 AM<br>Lunch: 12 PM - 4 PM<br>Dinner: 6 PM - 11 PM<br>Open 7 Days</p></div>
    <div><h4>Follow Us</h4><p>Instagram | Facebook | TikTok</p><p>Subscribe for offers:</p><input placeholder="Your Email"><button>Subscribe</button></div>
  </div>
  <div class="footer-bottom">© 2026 Zaika - Taste of Lahore | Made by Laraib Fatima | All Rights Reserved</div>
</footer>
<script src="assets/js/script.js"></script>
</body>
</html>