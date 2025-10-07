<?php
session_start();
$is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Blog | Gomukh Fab</title>
  <link rel="stylesheet" href="style1.css">
  <link rel="stylesheet" href="about.css">
</head>
<body class="about">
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
    <h2>Fabric Tips & Inspirations</h2>
    <div class="blogs">
      <h3>1. How to Identify Good Quality Fabric</h3>
      <p class="date">Posted on June 28, 2025</p>
      <p>High-quality fabric feels smooth and consistent. Look closely for tight weaves, check the strength by gently pulling it, and see if it wrinkles easily. Natural fabrics like cotton and silk often show their quality through softness and durability.</p>
    </div>
    <div class="blogs">
      <h3>2. Choosing the Right Fabric for Each Season</h3>
      <p class="date">Posted on June 25, 2025</p>
      <p>For summer, go with breathable fabrics like cotton and linen. In winter, wool and fleece offer warmth. During rainy season, use quick-dry synthetics or blends. Always consider your comfort and climate before choosing fabric.</p>
    </div>
    <div class="blogs">
      <h3>3. Handloom vs. Machine-Made Fabric: Know the Difference</h3>
      <p class="date">Posted on June 20, 2025</p>
      <p>Handloom fabrics are woven by artisans on manual looms and have slight irregularities that add character. Machine-made fabrics are uniform, fast to produce, and cost-effective. Supporting handloom means supporting tradition and sustainability.</p>
    </div>
    <div class="blogs">
      <h3>4. Understanding Fabric Labels</h3>
      <p class="date">Posted on June 18, 2025</p>
      <p>Labels on clothing tell you the fabric type (e.g., 100% cotton), and care symbols show how to wash, dry, or iron it. Always check GSM (grams per square meter) to understand thickness and weight of fabric.</p>
    </div>
    <div class="blogs">
      <h3>5. Natural vs Synthetic Fabrics</h3>
      <p class="date">Posted on June 15, 2025</p>
      <p>Natural fabrics like cotton, silk, and wool come from plants or animals and are breathable. Synthetic fabrics like polyester and nylon are man-made, wrinkle-resistant, and dry faster. Each has pros and cons depending on your use.</p>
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
