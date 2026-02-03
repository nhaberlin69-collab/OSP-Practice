<?php
require_once 'config.php';

// If already logged in, redirect to home
if (isUserLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? escapeString(trim($_POST['email'])) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        // Query database for user
        $sql = "SELECT user_id, email, password_hash, full_name FROM Users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                
                // Verify password
                if (verifyPassword($password, $user['password_hash'])) {
                    // Login successful
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_name'] = $user['full_name'];
                    
                    header('Location: index.php');
                    exit();
                } else {
                    $error = 'Invalid email or password.';
                }
            } else {
                $error = 'Invalid email or password.';
            }
            $stmt->close();
        } else {
            $error = 'Database error: ' . $conn->error;
        }
    }
}

// Handle signup
if (isset($_POST['signup_action'])) {
    echo json_encode(['message' => 'Sign Up Coming Soon. Please contact signup@rolsa.com']);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Rolsa Technologies</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/png" href="blacklogo.png">
</head>
<body>
    <!-- Login Page -->
    <div id="loginPage" class="page active">
        <div class="login-container">
            <div class="login-card">
                <img src="logo.png" alt="Rolsa Technologies Logo" class="logo">
                <h1>Sign In</h1>
                
                <?php if (!empty($error)): ?>
                    <div class="error-message" style="background-color: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="success-message" style="background-color: #ccffcc; color: #00cc00; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" class="btn-signin">Sign In</button>
                    <p class="login-link">Don't have an account? <a href="signup.php">Create one here</a></p>
                </form>
            </div>
        </div>
    </div>

    <script>
    </script>
</body>
</html>
