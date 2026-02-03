<?php
require_once 'config.php';

// If already logged in, redirect to home
if (isUserLoggedIn()) {
    header('Location: index.php');
    exit();
}

// Initialize variables
$email = '';
$full_name = '';
$error = '';
$success = '';

// Handle signup form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    $email = isset($_POST['email']) ? escapeString(trim($_POST['email'])) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $password_confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';
    $full_name = isset($_POST['full_name']) ? escapeString(trim($_POST['full_name'])) : '';
    
    // Validation
    if (empty($email) || empty($password) || empty($full_name)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $password_confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email already exists
        $check_sql = "SELECT user_id FROM Users WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        
        if ($check_stmt) {
            $check_stmt->bind_param("s", $email);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            
            if ($check_result->num_rows > 0) {
                $error = 'Email already exists. Please login or use a different email.';
            } else {
                // Hash password and create account
                $password_hash = hashPassword($password);
                
                $insert_sql = "INSERT INTO Users (email, password_hash, full_name) VALUES (?, ?, ?)";
                $insert_stmt = $conn->prepare($insert_sql);
                
                if ($insert_stmt) {
                    $insert_stmt->bind_param("sss", $email, $password_hash, $full_name);
                    
                    if ($insert_stmt->execute()) {
                        $success = 'Account created successfully! You can now login.';
                        // Clear form
                        $email = '';
                        $full_name = '';
                    } else {
                        $error = 'Error creating account. Please try again.';
                    }
                    $insert_stmt->close();
                } else {
                    $error = 'Database error: ' . $conn->error;
                }
            }
            $check_stmt->close();
        } else {
            $error = 'Database error: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Rolsa Technologies</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/png" href="blacklogo.png">
</head>
<body>
    <!-- Signup Page -->
    <div id="loginPage" class="page active">
        <div class="login-container">
            <div class="login-card">
                <img src="logo.png" alt="Rolsa Technologies Logo" class="logo">
                <h1>Create Account</h1>
                
                <?php if (!empty($error)): ?>
                    <div class="error-message" style="background-color: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="success-message" style="background-color: #ccffcc; color: #00cc00; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($success); ?>
                        <p style="margin-top: 10px;"><a href="login.php" style="color: #00cc00; text-decoration: underline;">Go to login</a></p>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="text" name="full_name" placeholder="Full Name" value="<?php echo htmlspecialchars($full_name); ?>" required>
                    <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required>
                    <input type="password" name="password" placeholder="Password (min 8 characters)" required>
                    <input type="password" name="password_confirm" placeholder="Confirm Password" required>
                    <button type="submit" name="signup" class="btn-signin">Create Account</button>
                    <p class="login-link">Already have an account? <a href="login.php">Sign In</a></p>
                </form>
            </div>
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
