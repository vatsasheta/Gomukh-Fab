<?php
session_start();
$is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
?>
<!DOCTYPE html>
<head lang="en">
  <title>FAQ's | Gomukh Fab</title>
  <link rel="stylesheet" href="style1.css">
  <link rel="stylesheet" href="FAQ.css">
</head>
<body id="faqbody">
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
    <h2>Frequently Asked Questions</h2>
    <div class="faq">
      <h4 class="faq-question">1. What fabrics do you sell?</h4>
      <p class="faq-answer">We offer a wide range of premium fabrics including cotton, silk, viscose, georgette, chiffon, linen, and blends suitable for fashion, home textiles, and commercial use. All our fabrics are sourced from certified suppliers and undergo quality testing.</p>
    </div>
    <div class="faq">
      <h4 class="faq-question">2. Do you offer bulk or wholesale discounts?</h4>
      <p class="faq-answer">Yes, we offer special pricing for bulk orders starting from 100 meters. Wholesale rates are available for quantities above 500 meters. Please use our custom orders form or contact our sales team for detailed quotations.</p>
    </div>
    <div class="faq">
      <h4 class="faq-question">3. What are the delivery times?</h4>
      <p class="faq-answer">Standard orders are delivered within 5-7 business days across India. Express delivery (1-3 days) is available for major cities. International shipping takes 10-15 business days. Bulk orders may require additional processing time.</p>
    </div>
    <div class="faq">
      <h4 class="faq-question">4. What is your return policy?</h4>
      <p class="faq-answer">Returns are accepted within 7 days of delivery for unused and uncut fabrics in original packaging. Quality issues are covered under our guarantee. Custom-printed or specially ordered fabrics may have different return terms.</p>
    </div>
    <div class="faq">
      <h4 class="faq-question">5. How can I track my order?</h4>
      <p class="faq-answer">Once shipped, you'll receive a tracking number via email and SMS. You can track your order on our courier partner's website or call our customer service for real-time updates.</p>
    </div>
    <div class="faq">
      <h4 class="faq-question">6. How do I care for my fabric?</h4>
      <p class="faq-answer">Each product includes specific care instructions. Generally, cottons can be machine-washed, silks require gentle hand-wash or dry cleaning, and synthetic blends are easy-care. Always test on a small piece first.</p>
    </div>
    <div class="faq">
      <h4 class="faq-question">7. Do you provide fabric samples?</h4>
      <p class="faq-answer">Yes, we provide fabric samples for bulk orders above 50 meters. Sample charges are adjusted against your final order. Contact us with your requirements for sample arrangements.</p>
    </div>
    <div class="faq">
      <h4 class="faq-question">8. Can you do custom printing or dyeing?</h4>
      <p class="faq-answer">Yes, we offer custom printing services including block printing, digital printing, and screen printing. Custom dyeing is available for minimum quantities of 100 meters. Lead time varies based on design complexity.</p>
    </div>
    <div class="faq">
      <h4 class="faq-question">9. What payment methods do you accept?</h4>
      <p class="faq-answer">We accept all major payment methods including credit/debit cards, net banking, UPI, and bank transfers. For bulk orders, we also accept purchase orders from established businesses with credit terms.</p>
    </div>
    <div class="faq">
      <h4 class="faq-question">10. Do you export internationally?</h4>
      <p class="faq-answer">Yes, we export to over 20 countries worldwide. We handle all export documentation and compliance. International customers get dedicated support for customs and shipping arrangements.</p>
    </div>
  </main>
  <footer>
    <div class="footer-container">
      <p>&copy; 2025 Gomukh Fab. All rights reserved.</p>
    </div>
  </footer>
  
  <script>
    const questions = document.querySelectorAll('.faq-question');
    questions.forEach(q => {
      q.addEventListener('click', () => {
        const answer = q.nextElementSibling;
        answer.classList.toggle('visible');
      });
      q.addEventListener('touchstart', (e) => {
        e.preventDefault();
        q.click();
      });
    });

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