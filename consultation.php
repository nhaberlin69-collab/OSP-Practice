<?php
require_once 'config.php';
requireLogin();

$user_id = getCurrentUserId();
$user_email = getCurrentUserEmail();
$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['schedule_consultation'])) {
    $name = escapeString($_POST['name'] ?? '');
    $email = escapeString($_POST['email'] ?? '');
    $phone = escapeString($_POST['phone'] ?? '');
    $address = escapeString($_POST['address'] ?? '');
    $service = escapeString($_POST['service'] ?? '');
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $message = escapeString($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($phone) || empty($date) || empty($time)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Insert consultation into database
        $sql = "INSERT INTO Consultations (user_id, full_name, email, phone, address, service_type, preferred_date, preferred_time, additional_info)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("issssssss", $user_id, $name, $email, $phone, $address, $service, $date, $time, $message);
            if ($stmt->execute()) {
                $success = "Thank you, $name! Your consultation request has been received. We'll contact you at $phone or $email to confirm.";
            } else {
                $error = "Error saving consultation: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Database error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation - Rolsa Technologies</title>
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
                <li><a href="education.php" class="nav-link">Education</a></li>
                <li><a href="consultation.php" class="nav-link active">Consultations</a></li>
                <li><a href="account.php" class="nav-link">Account</a></li>
                <li><a href="notifications.php" class="nav-link">Notifications</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="page-container">
        <h1>Schedule a Consultation</h1>
        
        <div class="consultation-content">
            <section class="consultation-section">
                <h2>Book Your Free Consultation</h2>
                <p>Our expert team is ready to help you find the perfect green energy solution for your home or business. Fill out the form below and we'll contact you to schedule a convenient time.</p>
                
                <?php if (!empty($error)): ?>
                    <div style="background-color: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div style="background-color: #ccffcc; color: #00cc00; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="consultation-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name:</label>
                            <input type="text" id="name" name="name" placeholder="Enter your name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address:</label>
                            <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($user_email); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number:</label>
                            <input type="tel" id="phone" name="phone" placeholder="Enter your phone" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Address:</label>
                            <input type="text" id="address" name="address" placeholder="Enter your address">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="service">Service of Interest:</label>
                        <select id="service" name="service" required>
                            <option value="">-- Select a Service --</option>
                            <option value="solar">Solar Panel Installation</option>
                            <option value="ev-charging">EV Charging Station</option>
                            <option value="energy-management">Smart Home Energy Management</option>
                            <option value="multiple">Multiple Services</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="date">Preferred Date:</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="time">Preferred Time:</label>
                        <select id="time" name="time" required>
                            <option value="">-- Select a Time --</option>
                            <option value="09:00">9:00 AM</option>
                            <option value="10:00">10:00 AM</option>
                            <option value="11:00">11:00 AM</option>
                            <option value="12:00">12:00 PM</option>
                            <option value="14:00">2:00 PM</option>
                            <option value="15:00">3:00 PM</option>
                            <option value="16:00">4:00 PM</option>
                            <option value="17:00">5:00 PM</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Additional Information:</label>
                        <textarea id="message" name="message" placeholder="Tell us more about your needs..." rows="4"></textarea>
                    </div>
                    
                    <input type="hidden" name="schedule_consultation" value="1">
                    <button type="submit" class="btn-primary">Schedule Consultation</button>
                </form>
            </section>

            <section class="consultation-section">
                <h2>Why Choose Our Services?</h2>
                <div class="why-choose-grid">
                    <div class="why-card">
                        <h3>Expert Team</h3>
                        <p>Our certified professionals have years of experience in green energy installation and maintenance.</p>
                    </div>
                    <div class="why-card">
                        <h3>Free Consultation</h3>
                        <p>Get personalized recommendations without any obligation or upfront costs.</p>
                    </div>
                    <div class="why-card">
                        <h3>Quality Guarantee</h3>
                        <p>All installations come with warranty and ongoing support for your peace of mind.</p>
                    </div>
                    <div class="why-card">
                        <h3>Flexible Scheduling</h3>
                        <p>We work around your schedule with convenient appointment times.</p>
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
