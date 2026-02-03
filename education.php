<?php
require_once 'config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Education - Rolsa Technologies</title>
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
                <li><a href="about.php" class="nav-link">About Us</a></li>
                <li><a href="education.php" class="nav-link active">Education</a></li>
                <li><a href="consultation.php" class="nav-link">Consultations</a></li>
                <li><a href="account.php" class="nav-link">Account</a></li>
                <li><a href="notifications.php" class="nav-link">Notifications</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="page-container">
        <h1>Green Energy Education</h1>
        
        <div class="education-content">
            <section class="education-section">
                <h2>Solar Panels</h2>
                <div class="product-card">
                    <div class="product-icon">☀️</div>
                    <h3>Harness the Power of the Sun</h3>
                    <p><strong>How it works:</strong> Solar panels convert sunlight into electricity using photovoltaic cells. They can be installed on rooftops or ground-mounted for maximum sun exposure.</p>
                    <p><strong>Benefits:</strong></p>
                    <ul>
                        <li>Reduces electricity bills by 50-80%</li>
                        <li>Renewable energy source with minimal maintenance</li>
                        <li>Increases home value</li>
                        <li>Government incentives and tax credits available</li>
                    </ul>
                    <p><strong>Carbon Impact:</strong> Average home solar system saves 3-4 tons of CO₂ per year, equivalent to planting 40-50 trees annually.</p>
                </div>
            </section>

            <section class="education-section">
                <h2>Electric Vehicle Charging</h2>
                <div class="product-card">
                    <div class="product-icon">⚡</div>
                    <h3>Charge Clean, Drive Green</h3>
                    <p><strong>How it works:</strong> EV charging stations provide safe, convenient charging for electric vehicles using dedicated electrical circuits and smart charging technology.</p>
                    <p><strong>Benefits:</strong></p>
                    <ul>
                        <li>Faster charging than standard outlets (Level 2 & DC Fast Charging)</li>
                        <li>Compatible with most electric vehicles</li>
                        <li>Smart scheduling for off-peak charging rates</li>
                        <li>Supports home and commercial installations</li>
                    </ul>
                    <p><strong>Carbon Impact:</strong> EVs produce 50-70% fewer emissions than gas vehicles. With a renewable energy source, this becomes nearly zero.</p>
                </div>
            </section>

            <section class="education-section">
                <h2>Smart Home Energy Management</h2>
                <div class="product-card">
                    <div class="product-icon">🏠</div>
                    <h3>Optimize Your Energy Usage</h3>
                    <p><strong>How it works:</strong> Smart systems monitor and control your home's energy consumption in real-time, automatically adjusting usage based on pricing, demand, and personal preferences.</p>
                    <p><strong>Benefits:</strong></p>
                    <ul>
                        <li>Reduces energy consumption by 10-20%</li>
                        <li>Real-time monitoring and analytics dashboard</li>
                        <li>Automated peak-time load shifting</li>
                        <li>Integration with renewable energy systems</li>
                    </ul>
                    <p><strong>Carbon Impact:</strong> Can reduce household carbon emissions by 1-2 tons per year through efficient energy management.</p>
                </div>
            </section>

            <section class="education-section">
                <h2>Tips to Reduce Your Carbon Footprint</h2>
                <div class="tips-grid">
                    <div class="tip-card">
                        <h3>1. Switch to Renewable Energy</h3>
                        <p>Install solar panels or switch to a renewable energy provider. This is the single most impactful change you can make.</p>
                    </div>
                    <div class="tip-card">
                        <h3>2. Improve Home Insulation</h3>
                        <p>Better insulation reduces heating and cooling needs, lowering your energy consumption significantly.</p>
                    </div>
                    <div class="tip-card">
                        <h3>3. Use Energy-Efficient Appliances</h3>
                        <p>ENERGY STAR certified appliances use 10-50% less energy than standard models.</p>
                    </div>
                    <div class="tip-card">
                        <h3>4. Drive Electric or Hybrid</h3>
                        <p>EVs produce 50-70% fewer emissions. Use our charging stations for convenient charging.</p>
                    </div>
                    <div class="tip-card">
                        <h3>5. Reduce Water Heating</h3>
                        <p>Shorter showers and cooler water temperatures can reduce energy use by 10-15%.</p>
                    </div>
                    <div class="tip-card">
                        <h3>6. Monitor Your Energy</h3>
                        <p>Use smart meters and energy management systems to track and reduce consumption.</p>
                    </div>
                </div>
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
