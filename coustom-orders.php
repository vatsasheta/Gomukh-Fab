<?php
session_start();
$is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
?>
<!DOCTYPE html>
<head lang="en">
  <title>Custom Orders | Gomukh Fab</title>  
  <link rel="stylesheet" href="style1.css">
  <link rel="stylesheet" href="custom.css"> 
</head>
<body id="c-orders">
  <div id="header">
    <div id="header1">
      <div id="header11">Gomukh</div>
      <div id="header12"> Fab</div>
    </div>
    <div id="header2"></div>
    <div id="header3">
      <?php if ($is_logged_in): ?>
        <div class="headerc">
          <nav>
            <a href="logout.php" class="headerc1"><label>Logout</label></a>
          </nav>
        </div>
      <?php else: ?>
        <div class="headerc">
          <nav>
            <a href="login.php" class="headerc1"><label>Login</label></a>
          </nav>
        </div>
        <div class="headerc">
          <nav>
            <a href="Register.php" class="headerc1"><label>Register</label></a>
          </nav>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <div id="navbar">
    <nav>
      <div class="navbar1"><a href="index.php">Home</a></div>
      <div class="navbar1"><a href="About.php">About Us</a></div>
      <div class="navbar1"><a href="fabric-type.php">Fabric Type</a></div>
      <div class="navbar1"><a href="product.php">Products</a></div>
      <div class="navbar1"><a href="coustom-orders.php">Custom Orders</a></div>
      <div class="navbar1"><a href="blog.php">Blog</a></div>
      <div class="navbar1"><a href="faq.php">FAQ</a></div>
      <div class="navbar1"><a href="contact.php">Contact Us</a></div>
      <div class="navbar1"><a href="cart.php">Cart</a></div>
      <button class="theme-toggle" onclick="toggleTheme()">Mode</button>
    </nav>
  </div>
  <main>
    <div class="custom-orders">
      <form action="index.php" method="POST">
        <label class="custom-label">Company/Contact Name *</label>
        <input type="text" name="company_name" placeholder="Name" class="custom-icon" required>
        <br><br>
        <label class="custom-label">Email Address *</label>
        <input type="email" name="email" class="custom-icon" required>
        <br><br>
        <label class="custom-label">Phone Number</label>
        <input type="tel" name="phone" class="custom-icon">
        <br><br>
        <label class="custom-label">Type of Fabric(s) Needed *</label>
        <input type="text" name="fabric_type" placeholder="E.g. Cotton, Linen, Printed Rayon" class="custom-icon" required>
        <br><br>
        <label class="custom-label">Estimated Quantity (in meters) *</label>
        <input type="number" name="quantity" required min="100" class="custom-icon">
        <br><br>
        <label class="custom-label">Preferred Delivery Location</label>
        <input type="text" name="location" placeholder="City, State or Country" class="custom-icon">
        <br><br>
        <label class="custom-label">Delivery Timeline (optional)</label>
        <input type="text" name="timeline" placeholder="E.g. Within 2 week" class="custom-icon">
        <br><br>
        <button type="submit" class="custom-icon"><label class="custom-label">Submit Bulk Inquiry</label></button>
      </form>
    </div>
  </main>
  <footer>
    <div class="footer-container">
      <p>&copy; 2025 Gomukh Fab. All rights reserved.</p>
    </div>
  </footer>
  <script>
    function toggleTheme() {
      const currentTheme = document.documentElement.getAttribute('data-theme');
      const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', newTheme);
      localStorage.setItem('theme', newTheme);
    }
    document.addEventListener('DOMContentLoaded', function() {
      const savedTheme = localStorage.getItem('theme') || 'light';
      document.documentElement.setAttribute('data-theme', savedTheme);
    });
  </script>
</body>
</html>