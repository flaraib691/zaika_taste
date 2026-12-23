<?php
$sent = false;
$customerName = "";
if(isset($_GET['success']) && $_GET['success'] == 1){
  $sent = true;
  $customerName = isset($_GET['name']) ? $_GET['name'] : "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | Zaika</title>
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
    <li><a href="contact.php" class="active">Contact</a></li>
    <li><a href="register.php" class="login-btn">Register</a></li>
    <li><a href="admin.php" class="login-btn">Admin</a></li>
  </ul>
</nav>

<div class="contact-header">
  <h1>📞 Contact Us</h1>
  <p>Koi sawal hai? Hum yahin hain - jaldi jawab denge</p>
</div>

<div class="contact-wrap">

<?php if($sent){ ?>
  <div class="contact-success">
    <h2>✅ Message Sent!</h2>
    <p>Shukriya <?php echo $customerName; ?>! Tumhara message mil gaya hai.</p>
    <p>Hum 24 hours me jawab denge. 📞 0300-1234567</p>
    <a href="menu.php">← Menu dekho</a>
  </div>
<?php } else { ?>

  <div class="contact-box">
    <h2>Send Message</h2>
    <form method="POST" action="php/save_contact.php">
      <p>Your Name:</p>
      <input type="text" name="name" placeholder="Apna naam likho" required>

      <p>Email:</p>
      <input type="email" name="email" placeholder="apna@email.com" required>

      <p>Phone Number:</p>
      <input type="text" name="phone" placeholder="0300-1234567">

      <p>Subject:</p>
      <select name="subject">
        <option>General Question</option>
        <option>Order Problem</option>
        <option>Table Booking</option>
        <option>Catering Inquiry</option>
        <option>Feedback</option>
        <option>Job Inquiry</option>
      </select>

      <p>Your Message:</p>
      <input type="text" name="message" placeholder="Apna message likho..." required>

      <br><br>
      <button type="submit" name="send_msg" class="btn">Send Message →</button>
    </form>
  </div>

  <div class="contact-box">
    <h2>Visit / Call Us</h2>
    <p>📍 <b>Address:</b><br>Main Gulberg, Lahore</p>
    <p>📞 <b>Phone:</b><br>0300-1234567<br>042-35712345</p>
    <p>✉️ <b>Email:</b><br>info@zaika.com<br>orders@zaika.com</p>
    <p>🕐 <b>Opening Hours:</b><br>Breakfast: 7 AM - 11 AM<br>Lunch: 12 PM - 4 PM<br>Dinner: 6 PM - 11 PM<br>Open 7 Days</p>
    <a href="booking.php">Book a Table →</a>
    <br><br>
    <a href="order.php">Order Now →</a>
  </div>

<?php } ?>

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