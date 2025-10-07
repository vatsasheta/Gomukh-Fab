<?php
session_start();
$is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
?>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Fabric Type | Gomukh Fab</title>
  <link rel="stylesheet" href="style1.css"> 
  <link rel="stylesheet" href="fab.css">
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body class="fabt">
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
      <div class="navbar1" id="admin-link" style="display:none;"><a href="admin_dashboard.php">Admin</a></div>
      <button class="theme-toggle" onclick="toggleTheme()">Mode</button>
    </nav>
  </div>
  <main>
    <div id="fabtype1">
      <div id="fabtype11"><img src="saree2.jpg" width="350px"></div>
      <div id="fabtype12">
        <p>Silk Fabric</p>
      </div> 
    </div>
    <div id="fabtype2">
      <div id="fabtype21"><img src="saree6.jpg" width="350px"></div>
      <div id="fabtype22">
        <p>Viscose Fabric</p>
      </div> 
    </div>
  </main>
  <footer>
    <div class="footer-container">
      <p>&copy; 2025 Gomukh Fab. All rights reserved.</p>
    </div>
  </footer>
  
  <script>
    function checkSessionStatus() {
      fetch('check_session.php')
        .then(response => response.json())
        .then(data => {
          if (data.loggedin) {
            document.getElementById('auth-section').innerHTML = '<nav><a href="logout.php" class="headerc1"><label>Logout</label></a></nav>';
            document.getElementById('register-section').style.display = 'none';
            
            if (data.is_admin) {
              document.getElementById('admin-link').style.display = 'block';
            }
          }
        })
        .catch(() => {
          // Default state
        });
    }

    function toggleTheme() {
      const currentTheme = document.documentElement.getAttribute('data-theme');
      const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
      
      document.documentElement.setAttribute('data-theme', newTheme);
      localStorage.setItem('theme', newTheme);
    }

    document.addEventListener('DOMContentLoaded', function() {
      const savedTheme = localStorage.getItem('theme') || 'light';
      document.documentElement.setAttribute('data-theme', savedTheme);
      
      checkSessionStatus();
    });
  </script>
</body>
</html>