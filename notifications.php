<?php
require_once 'config.php';
requireLogin();

$user_id = getCurrentUserId();

// Fetch notifications from database
$sql = "SELECT notification_id, title, message, is_read, created_at 
        FROM Notifications 
        WHERE user_id = ? 
        ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$notifications = $stmt->get_result();
$stmt->close();

// Fetch consultations
$sql = "SELECT consultation_id, full_name, email, phone, service_type, preferred_date, preferred_time, status
        FROM Consultations 
        WHERE user_id = ? 
        ORDER BY preferred_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$consultations = $stmt->get_result();
$stmt->close();

// Handle marking as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read'])) {
    $notif_id = intval($_POST['notification_id']);
    $sql = "UPDATE Notifications SET is_read = 1 WHERE notification_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $notif_id, $user_id);
    $stmt->execute();
    $stmt->close();
    header('Location: notifications.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Rolsa Technologies</title>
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
                <li><a href="consultation.php" class="nav-link">Consultations</a></li>
                <li><a href="account.php" class="nav-link">Account</a></li>
                <li><a href="notifications.php" class="nav-link active">Notifications</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="page-container">
        <h1>Notifications</h1>
        <div class="notifications-content">
            <?php
            $hasNotifications = false;
            $hasConsultations = $consultations && $consultations->num_rows > 0;
            $hasSystemNotifications = $notifications && $notifications->num_rows > 0;
            
            if (!$hasConsultations && !$hasSystemNotifications): ?>
                <p>No new notifications</p>
            <?php else: ?>
                <div class="notifications-list">
                    <?php if ($hasConsultations): ?>
                        <div class="notification-group">
                            <h3>Consultation Requests</h3>
                            <?php while ($consult = $consultations->fetch_assoc()): ?>
                                <div class="notification-item">
                                    <div class="notification-icon">📅</div>
                                    <div class="notification-content">
                                        <h4>Consultation Scheduled</h4>
                                        <p><strong><?php echo htmlspecialchars($consult['full_name']); ?></strong> requested a <?php echo htmlspecialchars($consult['service_type']); ?> consultation for <?php echo htmlspecialchars($consult['preferred_date']); ?> at <?php echo htmlspecialchars($consult['preferred_time']); ?></p>
                                        <p class="notification-time">Status: <strong><?php echo ucfirst($consult['status']); ?></strong></p>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($hasSystemNotifications): ?>
                        <div class="notification-group">
                            <h3>System Notifications</h3>
                            <?php while ($notif = $notifications->fetch_assoc()): ?>
                                <div class="notification-item" style="<?php echo $notif['is_read'] ? 'opacity: 0.7;' : ''; ?>">
                                    <div class="notification-icon">💡</div>
                                    <div class="notification-content">
                                        <h4><?php echo htmlspecialchars($notif['title']); ?></h4>
                                        <p><?php echo htmlspecialchars($notif['message']); ?></p>
                                        <p class="notification-time"><?php echo date('F d, Y', strtotime($notif['created_at'])); ?></p>
                                    </div>
                                    <?php if (!$notif['is_read']): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="notification_id" value="<?php echo $notif['notification_id']; ?>">
                                            <button type="submit" name="mark_read" class="btn-small">Mark Read</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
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
