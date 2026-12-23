<?php
$reviewDone = false;
$customerName = "";
if(isset($_POST['submit_review'])){
  $customerName = $_POST['name'];
  $reviewDone = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reviews | Zaika</title>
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
    <li><a href="reviews.php" class="active">Reviews</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="login.php" class="login-btn">Login</a></li>
    <li><a href="register.php" class="login-btn">Register</a></li>
    <li><a href="admin.php" class="login-btn">Admin</a></li>
  </ul>
</nav>

<div class="reviews-header">
  <h1>⭐ Customer Reviews</h1>
  <p>4.8 / 5 - 500+ Happy Customers</p>
</div>

<div class="reviews-wrap">

<?php if($reviewDone){ ?>
  <div class="review-success">
    <h2>✅ Shukriya <?php echo $customerName; ?>!</h2>
    <p>Tumhara review mil gaya hai. Hum isko jald show kar denge.</p>
    <a href="menu.php">← Menu dekho</a>
  </div>
<?php } ?>

  <div class="review-box">
    <h2>⭐⭐⭐⭐⭐ Ayesha Khan</h2>
    <p><b>Dish:</b> Chicken Biryani</p>
    <p>"Biryani itni mazedar thi ke 2 plate kha li! Bilkul ghar jaisa taste. Delivery bhi 25 min me aa gayi."</p>
    <p>📍 Gulberg, Lahore</p>
  </div>

  <div class="review-box">
    <h2>⭐⭐⭐⭐⭐ Muhammad Ali</h2>
    <p><b>Dish:</b> Beef Nihari</p>
    <p>"Nihari best hai Lahore me. 6 ghante wali baat sach hai, gosht bilkul gal gaya tha. Family ke sath gaye the."</p>
    <p>📍 Model Town, Lahore</p>
  </div>

  <div class="review-box">
    <h2>⭐⭐⭐⭐⭐ Fatima Raza</h2>
    <p><b>Dish:</b> BBQ Platter</p>
    <p>"Birthday pe BBQ platter order kiya tha. Sab ne bohat tareef ki. Rooftop sitting bhi bohat achi hai."</p>
    <p>📍 DHA, Lahore</p>
  </div>

  <div class="review-box">
    <h2>⭐⭐⭐⭐⭐ Hamza Sheikh</h2>
    <p><b>Dish:</b> Zinger Burger</p>
    <p>"Zinger crispy aur juicy tha. Price bhi reasonable hai. Har week order karta hun ab."</p>
    <p>📍 Johar Town, Lahore</p>
  </div>

  <div class="review-box">
    <h2>⭐⭐⭐⭐⭐ Sana Malik</h2>
    <p><b>Dish:</b> Halwa Puri</p>
    <p>"Sunday ko Halwa Puri khane gaye the, bilkul ammi ke hath jaisa. Staff bhi bohat polite hai."</p>
    <p>📍 Gulberg, Lahore</p>
  </div>

  <div class="review-box">
    <h2>⭐⭐⭐⭐ Bilal Ahmed</h2>
    <p><b>Dish:</b> Chicken Karahi</p>
    <p>"Karahi achi thi, thori spicy thi lekin mazedar. Agli baar mirch kam bolunga. Overall 4.5 star."</p>
    <p>📍 Cantt, Lahore</p>
  </div>

  <div class="review-box">
    <h2>Apna Review Likho</h2>
    <form method="POST" action="reviews.php">
      <p>Your Name:</p>
      <input type="text" name="name" placeholder="Apna naam likho" required>

      <p>Kaunsi Dish Try Ki?</p>
      <select name="dish">
        <option>Chicken Biryani</option>
        <option>Chicken Karahi</option>
        <option>Beef Nihari</option>
        <option>BBQ Platter</option>
        <option>Zinger Burger</option>
        <option>Halwa Puri</option>
        <option>Other Dish</option>
      </select>

      <p>Rating:</p>
      <select name="rating">
        <option>⭐⭐⭐⭐⭐ - 5 Star - Excellent</option>
        <option>⭐⭐⭐⭐ - 4 Star - Very Good</option>
        <option>⭐⭐⭐ - 3 Star - Good</option>
        <option>⭐⭐ - 2 Star - Average</option>
        <option>⭐ - 1 Star - Bad</option>
      </select>

      <p>Your Review:</p>
      <input type="text" name="review" placeholder="Khana kaisa laga?..." required>

      <br><br>
      <button type="submit" name="submit_review" class="btn">Submit Review →</button>
    </form>
  </div>

  <div class="review-box">
    <h2>Visit Zaika</h2>
    <p>📍 Main Gulberg, Lahore</p>
    <p>📞 0300-1234567</p>
    <p>🕐 Open 7 Days - 7 AM to 11 PM</p>
    <a href="booking.php">Book a Table →</a>
    <br><br>
    <a href="order.php">Order Now →</a>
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