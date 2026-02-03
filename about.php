<?php
require_once 'config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Rolsa Technologies</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/png" href="blacklogo.png">
</head>
<body>
    <!-- Main Navigation -->
    <nav id="navigation" class="navbar">
        <div class="nav-container">
            <img src="logo.png" alt="Rolsa Technologies Logo" class="navbar-logo">
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="about.php" class="nav-link active">About Us</a></li>
                <li><a href="education.php" class="nav-link">Education</a></li>
                <li><a href="consultation.php" class="nav-link">Consultations</a></li>
                <li><a href="account.php" class="nav-link">Account</a></li>
                <li><a href="notifications.php" class="nav-link">Notifications</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="page-container">
        <h1>About Rolsa Technologies</h1>
        
        <div class="about-content">
            <section class="about-section">
                <h2>Who We Are</h2>
                <p>Rolsa Technologies is a leading green technology company dedicated to helping individuals and businesses reduce their environmental impact while embracing sustainable energy solutions. We believe that the future is green, and we're committed to making sustainable technology accessible to everyone.</p>
            </section>

            <section class="about-section">
                <h2>Our Expertise</h2>
                <div class="services-grid">
                    <div class="service-card">
                        <div class="service-icon">☀️</div>
                        <h3>Solar Panel Installation & Maintenance</h3>
                        <p>Professional installation and ongoing maintenance of high-efficiency solar panels to harness the power of renewable energy for your home or business.</p>
                    </div>
                    <div class="service-card">
                        <div class="service-icon">⚡</div>
                        <h3>EV Charging Stations</h3>
                        <p>State-of-the-art electric vehicle charging infrastructure designed for residential and commercial properties, supporting the transition to electric vehicles.</p>
                    </div>
                    <div class="service-card">
                        <div class="service-icon">🏠</div>
                        <h3>Smart Home Energy Management</h3>
                        <p>Advanced energy management systems that optimize your home's energy consumption, reduce waste, and lower your utility bills.</p>
                    </div>
                </div>
            </section>

            <section class="about-section">
                <h2>Our Mission</h2>
                <p>To empower customers with the knowledge and tools they need to make informed decisions about sustainable energy. We provide comprehensive information about green energy products on the market and offer practical guidance on reducing carbon footprints.</p>
            </section>

            <section class="about-section">
                <h2>What We Offer</h2>
                <div class="offer-list">
                    <div class="offer-item">
                        <h3>📚 Education & Information</h3>
                        <p>Learn about green energy products currently available and discover effective ways to reduce your carbon footprint.</p>
                    </div>
                    <div class="offer-item">
                        <h3>📊 Carbon Footprint Calculator</h3>
                        <p>Track your energy consumption and understand your environmental impact with our intuitive carbon footprint calculator.</p>
                    </div>
                    <div class="offer-item">
                        <h3>📅 Consultation & Installation Scheduling</h3>
                        <p>Book consultations with our experts and schedule installations at a time that works best for you.</p>
                    </div>
                </div>
            </section>

            <section class="about-section cta-section">
                <h2>Ready to Go Green?</h2>
                <p>Start your sustainability journey today. Use our tools to understand your energy use and explore how our solutions can help you make a positive impact on the environment.</p>
                <a href="index.php" class="btn-primary">Get Started</a>
            </section>
        </div>
    </div>

    <footer class="site-footer" aria-label="Site footer">
        <div class="page-container footer-inner footer-grid">
            <div class="footer-col about">
                <a href="index.php" class="footer-brand"><img src="logo.png" alt="Rolsa logo" class="footer-logo"></a>
                <p class="muted">Helping people and organizations reduce their environmental footprint.</p>
            </div>

            <nav class="footer-col links" aria-label="Footer navigation">
                <h4>Explore</h4>
                <ul>
                    <li><a href="about.php">About</a></li>
                    <li><a href="education.php">Education</a></li>
                    <li><a href="consultation.php">Consultation</a></li>
                    <li><a href="account.php">Account</a></li>
                </ul>
            </nav>

            <div class="footer-col resources">
                <h4>Resources</h4>
                <ul>
                    <li><a href="signup.php">Sign up</a></li>
                    <li><a href="notifications.php">Notifications</a></li>
                    <li><a href="about.php#privacy">Privacy</a></li>
                </ul>
            </div>

            <div class="footer-col contact">
                <h4>Contact</h4>
                <p class="muted">Email: <a href="mailto:info@rolsa.example">info@rolsa.example</a></p>
                <p class="muted">Phone: <a href="tel:+441234567890">+44 1234 567 890</a></p>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="page-container footer-bottom-inner">
                <p class="small muted">&copy; <span id="footerYear"></span> Rolsa Technologies — All rights reserved.</p>
                <div class="social">
                    <a href="#" aria-label="Twitter">Twitter</a>
                    <a href="#" aria-label="LinkedIn">LinkedIn</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('footerYear') && (document.getElementById('footerYear').textContent = new Date().getFullYear());
    </script>
</body>
</html>
