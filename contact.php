<?php
// FILE 7: contact.php
session_start();
$is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Contact | Gomukh Fab</title>
  <link rel="stylesheet" href="style1.css">
  <link rel="stylesheet" href="contact.css">
</head>
<body class="contact">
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
  <main class="contact-container">
    <h2>Contact Us</h2>
    <div id="successMessage" style="display:none;" class="alert alert-success">
      Thank you! Your message has been sent successfully.
    </div>
    <form action="process_form.php" method="POST" class="contact-form">
      <input type="hidden" name="contact_form" value="1">
      <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required minlength="2">
      </div>
      <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>
      </div>
      <div class="form-group">
        <label for="message">Message:</label>
        <textarea name="message" id="message" rows="5" required minlength="10" placeholder="Tell us how we can help you..."></textarea>
      </div>
      <div class="form-group">
        <button type="submit">Send Message</button>
      </div>
    </form>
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
      if (window.location.search.includes('success=1')) {
        document.getElementById('successMessage').style.display = 'block';
        document.querySelector('.contact-form').style.display = 'none';
        setTimeout(function() {
          document.getElementById('successMessage').style.display = 'none';
          document.querySelector('.contact-form').style.display = 'block';
          document.querySelector('.contact-form').reset();
          window.history.replaceState({}, document.title, "contact.php");
        }, 5000);
      }
    });
  </script>
  <style>
    .alert-success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      text-align: center;
    }
  </style>
</body>
</html>
  