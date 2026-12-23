<?php
session_start();
if(!isset($_SESSION['user'])){
}
$adminName = isset($_SESSION['user']) ? $_SESSION['user'] : "Laraib Fatima";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Zaika</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ===== NAVBAR - Same as index.php ===== -->
<nav class="navbar">
  <a href="index.php" class="logo-box">
    <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=100" alt="Zaika Logo" class="logo-img">
    <span>Zaika <b>- Taste of Lahore</b></span>
  </a>
  <ul class="nav-links" id="navLinks">
    <li><a href="index.php">Home</a></li>
    <li><a href="menu.php">Menu</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="order.php">Order Now</a></li>
    <li><a href="booking.php">Booking</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="reviews.php">Reviews</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="login.php" class="login-btn">Logout</a></li>
    <li><a href="register.php" class="login-btn">Register</a></li>
    <li><a href="admin.php" class="login-btn">Admin</a></li>
  </ul>
</nav>

<div class="admin-header">
  <h1>👩‍💼 Admin Dashboard</h1>
  <p>Welcome, <?php echo $adminName; ?>! - Zaika ka full control yahan se</p>
</div>

<div class="admin-wrap">

  <div class="admin-box">
    <h2>📊 Aaj ka Summary</h2>
    <p><b>Total Orders Today:</b> 24</p>
    <p><b>Total Booking Today:</b> 8 Tables</p>
    <p><b>Total Revenue Today:</b> Rs 18,450</p>
    <p><b>Total Customers:</b> 500+</p>
    <p><b>Rating:</b> ⭐ 4.8 / 5</p>
  </div>

  <div class="admin-box">
    <h2>🛵 Recent Orders</h2>
    <p><b>#101</b> - Ayesha Khan - Chicken Biryani x 2 - Rs 900 - Cash on Delivery - ✅ Delivered</p>
    <p><b>#102</b> - Muhammad Ali - Beef Nihari x 1 - Rs 650 - JazzCash - 🚚 On the Way</p>
    <p><b>#103</b> - Fatima Raza - BBQ Platter x 1 - Rs 1850 - Cash on Delivery - ⏳ Preparing</p>
    <p><b>#104</b> - Hamza Sheikh - Zinger Burger x 2 - Rs 1300 - Easypaisa - ✅ Delivered</p>
    <a href="order.php">New Order Dekho →</a>
  </div>

  <div class="admin-box">
    <h2>🍽️ Table Bookings</h2>
    <p><b>Booking #1</b> - Sana Malik - 4 People - Dinner 7 PM - Rooftop - ✅ Confirmed</p>
    <p><b>Booking #2</b> - Bilal Ahmed - 2 People - Lunch 1 PM - Indoor - ✅ Confirmed</p>
    <p><b>Booking #3</b> - Hira Khan - 6 People - Dinner 8 PM - Family Room - ⏳ Pending</p>
    <a href="booking.php">New Booking Dekho →</a>
  </div>

  <div class="admin-box">
    <h2>🍔 Menu Management</h2>
    <p><b>Total Dishes:</b> 66 Dishes</p>
    <p>Breakfast: 11 | Lunch: 15 | Dinner: 20 | Desserts: 10 | Drinks: 10</p>
    <p><b>Most Popular:</b> Chicken Biryani, Beef Nihari, BBQ Platter</p>
    <a href="menu.php">Menu Dekho →</a>
  </div>

  <div class="admin-box">
    <h2>⭐ Recent Reviews</h2>
    <p><b>Ayesha Khan:</b> ⭐⭐⭐⭐⭐ - "Biryani best thi!"</p>
    <p><b>Muhammad Ali:</b> ⭐⭐⭐⭐⭐ - "Nihari Lahore me best hai"</p>
    <p><b>Fatima Raza:</b> ⭐⭐⭐⭐⭐ - "Rooftop bohat acha hai"</p>
    <a href="reviews.php">Saare Reviews Dekho →</a>
  </div>

  <div class="admin-box">
    <h2>✉️ Recent Messages</h2>
    <p><b>Ali Raza:</b> "Catering ke liye price kya hai 100 log ke liye?"</p>
    <p><b>Sara Khan:</b> "Birthday decoration available hai?"</p>
    <a href="contact.php">Saare Messages Dekho →</a>
  </div>

  <div class="admin-box">
    <h2>⚙️ Quick Links</h2>
    <p><a href="index.php">🏠 View Website</a></p>
    <p><a href="menu.php">🍔 View Menu</a></p>
    <p><a href="order.php">🛵 New Order</a></p>
    <p><a href="booking.php">🍽️ New Booking</a></p>
    <p><a href="login.php">🚪 Logout</a></p>
  </div>

</div>

<!-- ===== FOOTER - Same as index.php ===== -->
<footer class="footer">
  <div class="footer-grid">
    <div>
      <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=100" class="footer-logo" alt="Zaika Logo">
      <p>Zaika - Lahore ka sab se pasandeeda restaurant. Fresh, Halal aur mazedar khana - rozana.</p>
      <p>📍 Main Gulberg, Lahore<br>📞 0300-1234567<br>✉️ info@zaika.com</p>
    </div>
    <div>
      <h4>Quick Links</h4>
      <a href="menu.php">Menu</a><br>
      <a href="order.php">Order Now</a><br>
      <a href="booking.php">Table Booking</a><br>
      <a href="reviews.php">Reviews</a>
    </div>
    <div>
      <h4>Opening Hours</h4>
      <p>Breakfast: 7 AM - 11 AM<br>Lunch: 12 PM - 4 PM<br>Dinner: 6 PM - 11 PM<br>Open 7 Days</p>
    </div>
    <div>
      <h4>Follow Us</h4>
      <p>Instagram | Facebook | TikTok</p>
      <p>Subscribe for offers:</p>
      <input placeholder="Your Email"><button>Subscribe</button>
    </div>
  </div>
  <div class="footer-bottom">© 2026 Zaika - Taste of Lahore | Made by Laraib Fatima | All Rights Reserved</div>
</footer>

</body>
</html>