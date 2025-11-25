<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>The Future of Banking - MaeBank</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #1a237e;
      --primary-light: #534bae;
      --primary-dark: #000051;
      --secondary: #00b8d4;
      --secondary-light: #62ebff;
      --secondary-dark: #0088a3;
      --accent: #ff6d00;
      --light: #f8f9fa;
      --dark: #212529;
      --gray: #6c757d;
      --gray-light: #e9ecef;
      --success: #00c853;
      --border-radius: 12px;
      --box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
      --transition: all 0.3s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      line-height: 1.6;
      color: var(--dark);
      background-color: #f5f7fb;
      overflow-x: hidden;
    }

    /* Header */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 5%;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      position: fixed;
      width: 100%;
      top: 0;
      z-index: 1000;
      transition: var(--transition);
    }

    .logo {
      font-size: 1.8rem;
      font-weight: 800;
      color: var(--primary);
    }

    .logo span {
      color: var(--secondary);
    }

    nav ul {
      display: flex;
      list-style: none;
      gap: 30px;
    }

    nav a {
      text-decoration: none;
      color: var(--dark);
      font-weight: 500;
      transition: var(--transition);
      position: relative;
    }

    nav a:hover {
      color: var(--primary);
    }

    nav a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -5px;
      left: 0;
      background: var(--primary);
      transition: var(--transition);
    }

    nav a:hover::after {
      width: 100%;
    }

    .header-buttons {
      display: flex;
      gap: 15px;
    }

    .btn {
      padding: 10px 20px;
      border-radius: var(--border-radius);
      text-decoration: none;
      font-weight: 600;
      transition: var(--transition);
      display: inline-block;
    }

    .btn.primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      color: white;
      box-shadow: 0 4px 12px rgba(26, 35, 126, 0.2);
    }

    .btn.primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(26, 35, 126, 0.3);
    }

    .btn.secondary {
      background: transparent;
      color: var(--primary);
      border: 1px solid var(--primary);
    }

    .btn.secondary:hover {
      background: rgba(26, 35, 126, 0.05);
    }

    /* Hero Section */
    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 120px 5% 80px;
      max-width: 1400px;
      margin: 0 auto;
    }

    .hero-content {
      flex: 1;
      max-width: 600px;
    }

    .hero h1 {
      font-size: 3.5rem;
      font-weight: 800;
      line-height: 1.2;
      margin-bottom: 20px;
      color: var(--primary);
    }

    .hero h1 span {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .hero p {
      font-size: 1.2rem;
      color: var(--gray);
      margin-bottom: 30px;
      max-width: 500px;
    }

    .stats {
      display: flex;
      gap: 40px;
      margin-top: 40px;
    }

    .stats p {
      font-size: 1rem;
      margin-bottom: 0;
    }

    .stats strong {
      display: block;
      font-size: 2rem;
      color: var(--primary);
      margin-bottom: 5px;
    }

    .hero-image {
      flex: 1;
      display: flex;
      justify-content: flex-end;
      position: relative;
    }

    .hero-image img {
      max-width: 100%;
      border-radius: 20px;
      box-shadow: var(--box-shadow);
      transform: perspective(1000px) rotateY(-10deg);
      transition: var(--transition);
    }

    .hero-image:hover img {
      transform: perspective(1000px) rotateY(-5deg);
    }

    /* Features Section */
    .features {
      padding: 80px 5%;
      background: white;
    }

    .section-header {
      text-align: center;
      max-width: 700px;
      margin: 0 auto 60px;
    }

    .section-header h2 {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 15px;
    }

    .section-header p {
      font-size: 1.1rem;
      color: var(--gray);
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .feature-card {
      background: white;
      border-radius: var(--border-radius);
      padding: 30px;
      box-shadow: var(--box-shadow);
      transition: var(--transition);
      text-align: center;
    }

    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .feature-icon {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      color: white;
      font-size: 1.8rem;
    }

    .feature-card h3 {
      font-size: 1.4rem;
      margin-bottom: 15px;
      color: var(--primary);
    }

    .feature-card p {
      color: var(--gray);
    }

    /* CTA Section */
    .cta {
      padding: 100px 5%;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      text-align: center;
      border-radius: 20px;
      margin: 80px 5%;
      box-shadow: var(--box-shadow);
    }

    .cta h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .cta p {
      font-size: 1.2rem;
      max-width: 600px;
      margin: 0 auto 30px;
      opacity: 0.9;
    }

    .cta .btn {
      background: white;
      color: var(--primary);
    }

    .cta .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(255, 255, 255, 0.2);
    }

    /* Footer */
    footer {
      background: var(--dark);
      color: white;
      padding: 60px 5% 30px;
    }

    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 40px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .footer-column h3 {
      font-size: 1.2rem;
      margin-bottom: 20px;
      color: var(--secondary);
    }

    .footer-column ul {
      list-style: none;
    }

    .footer-column ul li {
      margin-bottom: 10px;
    }

    .footer-column a {
      color: rgba(255, 255, 255, 0.7);
      text-decoration: none;
      transition: var(--transition);
    }

    .footer-column a:hover {
      color: white;
    }

    .social-links {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }

    .social-links a {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
    }

    .social-links a:hover {
      background: var(--secondary);
      transform: translateY(-3px);
    }

    .copyright {
      text-align: center;
      margin-top: 50px;
      padding-top: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      color: rgba(255, 255, 255, 0.5);
    }

    /* Responsive Design */
    @media (max-width: 992px) {
      .hero {
        flex-direction: column;
        text-align: center;
        padding-top: 100px;
      }

      .hero-content {
        margin-bottom: 50px;
      }

      .hero h1 {
        font-size: 2.8rem;
      }

      .stats {
        justify-content: center;
      }
    }

    @media (max-width: 768px) {
      header {
        flex-direction: column;
        padding: 15px 5%;
      }

      nav ul {
        margin: 20px 0;
        gap: 20px;
      }

      .header-buttons {
        width: 100%;
        justify-content: center;
      }

      .hero h1 {
        font-size: 2.2rem;
      }

      .stats {
        flex-direction: column;
        gap: 20px;
      }
    }

    @media (max-width: 576px) {
      nav ul {
        flex-direction: column;
        text-align: center;
        gap: 15px;
      }

      .hero h1 {
        font-size: 1.8rem;
      }

      .section-header h2 {
        font-size: 2rem;
      }
    }

    /* Animations */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animate-fade-in {
      animation: fadeInUp 0.8s ease forwards;
    }

    .delay-1 {
      animation-delay: 0.2s;
    }

    .delay-2 {
      animation-delay: 0.4s;
    }

    .delay-3 {
      animation-delay: 0.6s;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <div class="logo">Mae<span>Bank</span></div>
    <nav>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">Introduction</a></li>
        <li><a href="#">Products</a></li>
        <li><a href="#">Steps</a></li>
        <li><a href="#">Location</a></li>
      </ul>
    </nav>
    <div class="header-buttons">
      <a href="login.php" class="btn secondary">Login</a>
      <a href="signup.php" class="btn primary">Sign Up</a>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1 class="animate-fade-in">The <span>Future</span> of Banking</h1>
      <p class="animate-fade-in delay-1">Simplify your transfers and easily manage your finances with our cutting-edge digital banking platform.</p>
      <a href="#" class="btn primary animate-fade-in delay-2">Explore More</a>
      <div class="stats animate-fade-in delay-3">
        <p><strong>₱20B+</strong><br>Total Transactions</p>
        <p><strong>582K+</strong><br>Active Users</p>
        <p><strong>99.9%</strong><br>Uptime</p>
      </div>
    </div>

    <div class="hero-image">
      <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Modern Banking App">
    </div>
  </section>

  <!-- Features Section -->
  <section class="features">
    <div class="section-header">
      <h2>Why Choose MaeBank?</h2>
      <p>Experience banking reimagined with our innovative features</p>
    </div>
    <div class="features-grid">
      <div class="feature-card animate-fade-in">
        <div class="feature-icon">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h3>Bank-Level Security</h3>
        <p>Your funds and data are protected with enterprise-grade security measures and encryption.</p>
      </div>
      <div class="feature-card animate-fade-in delay-1">
        <div class="feature-icon">
          <i class="fas fa-bolt"></i>
        </div>
        <h3>Instant Transfers</h3>
        <p>Send money to anyone, anywhere in seconds with our lightning-fast transfer technology.</p>
      </div>
      <div class="feature-card animate-fade-in delay-2">
        <div class="feature-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <h3>Smart Analytics</h3>
        <p>Gain insights into your spending habits with our intelligent financial analytics tools.</p>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta animate-fade-in">
    <h2>Ready to Get Started?</h2>
    <p>Join thousands of satisfied customers who have transformed their banking experience</p>
    <a href="signup.php" class="btn">Create Your Account</a>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-content">
      <div class="footer-column">
        <h3>MaeBank</h3>
        <p>Redefining banking for the digital age with security, speed, and simplicity.</p>
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
      <div class="footer-column">
        <h3>Products</h3>
        <ul>
          <li><a href="#">Personal Banking</a></li>
          <li><a href="#">Business Accounts</a></li>
          <li><a href="#">Investment</a></li>
          <li><a href="#">Loans</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Company</h3>
        <ul>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Press</a></li>
          <li><a href="#">Blog</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Support</h3>
        <ul>
          <li><a href="#">Help Center</a></li>
          <li><a href="#">Contact Us</a></li>
          <li><a href="#">Security</a></li>
          <li><a href="#">Privacy Policy</a></li>
        </ul>
      </div>
    </div>
    <div class="copyright">
      <p>&copy; 2023 MaeBank. All rights reserved.</p>
    </div>
  </footer>

  <script>
    // Header scroll effect
    window.addEventListener('scroll', function() {
      const header = document.querySelector('header');
      if (window.scrollY > 50) {
        header.style.background = 'rgba(255, 255, 255, 0.98)';
        header.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
      } else {
        header.style.background = 'rgba(255, 255, 255, 0.95)';
        header.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.05)';
      }
    });

    // Animation on scroll
    document.addEventListener('DOMContentLoaded', function() {
      const animatedElements = document.querySelectorAll('.animate-fade-in');
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = 1;
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, { threshold: 0.1 });
      
      animatedElements.forEach(el => {
        el.style.opacity = 0;
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        observer.observe(el);
      });
    });
  </script>
</body>
</html>