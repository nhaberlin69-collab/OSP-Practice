<?php
require_once 'config.php';
requireLogin();

$user_id = getCurrentUserId();
$user_email = getCurrentUserEmail();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rolsa Technologies — Home</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/png" href="blacklogo.png">
</head>
<body>
    <!-- Main Navigation -->
    <nav id="navigation" class="navbar">
        <div class="nav-container">
            <a href="index.php"><img src="logo.png" alt="Rolsa Technologies Logo" class="navbar-logo"></a>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link active">Home</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
                <li><a href="education.php" class="nav-link">Education</a></li>
                <li><a href="consultation.php" class="nav-link">Consultation</a></li>
                <li><a href="account.php" class="nav-link">Account</a></li>
                <li><a href="notifications.php" class="nav-link">Notifications</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Landing Hero -->
    <header class="hero">
        <div class="hero-inner page-container">
            <div class="hero-content">
                <h1 class="hero-title">Measure. Reduce. Thrive.</h1>
                <p class="hero-sub">Track your carbon footprint, learn sustainable habits, and access expert consultation to lower your impact.</p>
                <div class="hero-ctas">
                    <button class="btn-primary" id="calculateBtn">Calculate My Footprint</button>
                    <a href="education.php" class="btn-secondary">Learn More</a>
                </div>
            </div>
            <div class="hero-visual">
                <img src="hero-illustration.png" alt="Sustainability illustration" onerror="this.onerror=null;this.src='logo.png';" />
            </div>
        </div>
    </header>

    <!-- Features -->
    <section class="features page-container">
        <h2>What We Offer</h2>
        <div class="features-grid">
            <div class="feature">
                <h3>Easy Footprint Calculator</h3>
                <p>Quickly estimate your household emissions and get actionable tips to reduce them.</p>
            </div>
            <div class="feature">
                <h3>Guided Learning</h3>
                <p>Short courses and bite-sized lessons designed to help you build sustainable habits.</p>
            </div>
            <div class="feature">
                <h3>Personal Consultations</h3>
                <p>Book time with our experts to create a tailored reduction plan for home or business.</p>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section class="how-it-works page-container">
        <h2>How it Works</h2>
        <ol class="steps">
            <li><strong>Measure:</strong> Use the calculator to get a baseline.</li>
            <li><strong>Learn:</strong> Follow tailored learning paths to cut emissions.</li>
            <li><strong>Act:</strong> Implement changes and track progress over time.</li>
        </ol>
    </section>

    <!-- Testimonials -->
    <section class="testimonials page-container">
        <h2>User Stories</h2>
        <div class="testimonial-list">
            <blockquote class="testimonial">"Using Rolsa, I reduced my monthly footprint by 30% in six months."<cite>— Alex, Teacher</cite></blockquote>
            <blockquote class="testimonial">"The consultation helped our small business go green without breaking the bank."<cite>— Priya, Shop Owner</cite></blockquote>
        </div>
    </section>

    <!-- CTA Footer -->
    <section class="final-cta page-container">
        <h2>Ready to start reducing your impact?</h2>
        <div class="hero-ctas">
            <button class="btn-primary" id="calculateBtn2">Calculate Now</button>
            <a href="consultation.php" class="btn-secondary">Book Consultation</a>
        </div>
    </section>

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

    <!-- Calculator Modal (reused) -->
    <div id="calculatorModal" class="modal hidden">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Calculate Your Carbon Footprint</h2>
            <form id="calculatorForm">
                <div class="form-group">
                    <label for="electricity">Monthly Electricity Usage (kWh):</label>
                    <input type="number" id="electricity" min="0" step="0.1" required>
                </div>
                <div class="form-group">
                    <label for="gas">Monthly Gas Usage (m³):</label>
                    <input type="number" id="gas" min="0" step="0.1" required>
                </div>
                <div class="form-group">
                    <label for="transport">Monthly Transport (miles):</label>
                    <input type="number" id="transport" min="0" step="0.1" required>
                </div>
                <button type="submit" class="btn-primary">Calculate</button>
            </form>
            <div id="result" class="result hidden">
                <h3>Your Carbon Footprint</h3>
                <p id="resultText"></p>
            </div>
        </div>
    </div>

    <script>
        // Simple helpers
        function calculateCarbonFootprint(electricity, gas, transport) {
            return (electricity * 0.233) + (gas * 2.04) + (transport * 0.21);
        }

        // Activate nav link
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.getAttribute('href') === 'index.php') link.classList.add('active');
            else link.classList.remove('active');
        });

        // Modal controls
        function openCalculator() {
            const modal = document.getElementById('calculatorModal');
            const form = document.getElementById('calculatorForm');
            modal.classList.remove('hidden');
            form.reset();
            document.getElementById('result').classList.add('hidden');
        }

        document.getElementById('calculateBtn')?.addEventListener('click', openCalculator);
        document.getElementById('calculateBtn2')?.addEventListener('click', openCalculator);

        document.querySelectorAll('.close').forEach(btn => btn.addEventListener('click', () => {
            document.getElementById('calculatorModal').classList.add('hidden');
        }));

        window.addEventListener('click', (e) => {
            if (e.target === document.getElementById('calculatorModal')) {
                document.getElementById('calculatorModal').classList.add('hidden');
            }
        });

        // Calculator submit
        document.getElementById('calculatorForm')?.addEventListener('submit', (e) => {
            e.preventDefault();
            const electricity = parseFloat(document.getElementById('electricity').value) || 0;
            const gas = parseFloat(document.getElementById('gas').value) || 0;
            const transport = parseFloat(document.getElementById('transport').value) || 0;
            const footprint = calculateCarbonFootprint(electricity, gas, transport);
            document.getElementById('resultText').textContent = `Your monthly carbon footprint is ${footprint.toFixed(2)} kg CO₂`;
            document.getElementById('result').classList.remove('hidden');
        });
    </script>
</body>
</html>
