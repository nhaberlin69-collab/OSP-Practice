<?php
require_once 'config.php';
requireLogin();

$user_id = getCurrentUserId();
$user_email = getCurrentUserEmail();

// Fetch user data
$sql = "SELECT * FROM Users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch total readings and stats
$sql = "SELECT COUNT(*) as total_readings, 
               ROUND(SUM(carbon_emissions), 2) as total_carbon,
               ROUND(SUM(energy_consumption), 2) as total_energy,
               ROUND(AVG(carbon_emissions), 2) as avg_carbon
        FROM EnergyData WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
$stmt->close();

$totalReadings = $stats['total_readings'] ?? 0;
$totalCarbon = $stats['total_carbon'] ?? 0;
$totalEnergy = $stats['total_energy'] ?? 0;
$avgCarbon = $stats['avg_carbon'] ?? 0;
$potentialSavings = $totalEnergy > 0 ? round($totalEnergy * 0.15) : '--';
$userName = $user['full_name'] ?: explode('@', $user_email)[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account - Rolsa Technologies</title>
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
                <li><a href="account.php" class="nav-link active">Account</a></li>
                <li><a href="notifications.php" class="nav-link">Notifications</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="page-container">
        <h1>My Account</h1>
        
        <div class="account-content">
            <!-- Profile Section -->
            <section class="account-section">
                <h2>Profile Information</h2>
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-avatar">👤</div>
                        <div class="profile-details">
                            <h3 id="userNameDisplay"><?php echo htmlspecialchars($userName); ?></h3>
                            <p id="userEmailDisplay"><?php echo htmlspecialchars($user_email); ?></p>
                            <p class="member-since">Member since <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Quick Actions -->
            <section class="account-section">
                <h2>Quick Actions</h2>
                <div class="actions-grid">
                    <div class="action-card">
                        <div class="action-icon">📊</div>
                        <h3>View Dashboard</h3>
                        <p>Track your carbon footprint and energy consumption over time.</p>
                        <a href="dashboard.php" class="btn-primary">Go to Dashboard</a>
                    </div>
                    <div class="action-card">
                        <div class="action-icon">🧮</div>
                        <h3>Calculate Footprint</h3>
                        <p>Quick one-time carbon footprint calculation.</p>
                        <button class="btn-primary" id="quickCalculateBtn">Calculate Now</button>
                    </div>
                    <div class="action-card">
                        <div class="action-icon">📅</div>
                        <h3>Schedule Consultation</h3>
                        <p>Book a consultation with our green energy experts.</p>
                        <a href="consultation.php" class="btn-primary">Schedule Now</a>
                    </div>
                </div>
            </section>

            <!-- Statistics -->
            <section class="account-section">
                <h2>Your Progress</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">📈</div>
                        <h3>Total Readings</h3>
                        <p class="stat-number" id="totalReadings"><?php echo $totalReadings; ?></p>
                        <p class="stat-label">monthly data points</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">💰</div>
                        <h3>Potential Savings</h3>
                        <p class="stat-number" id="potentialSavings"><?php echo $potentialSavings === '--' ? '--' : '$' . $potentialSavings . '/month'; ?></p>
                        <p class="stat-label">with solar installation</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">🌍</div>
                        <h3>Carbon Reduction Goal</h3>
                        <p class="stat-number">25%</p>
                        <p class="stat-label">annual target</p>
                    </div>
                </div>
            </section>

            <!-- Account Settings -->
            <section class="account-section">
                <h2>Account Settings</h2>
                <div class="settings-list">
                    <div class="setting-item">
                        <div class="setting-info">
                            <h3>Email Notifications</h3>
                            <p>Receive updates about energy tips and special offers</p>
                        </div>
                        <input type="checkbox" id="emailNotifications" checked>
                    </div>
                    <div class="setting-item">
                        <div class="setting-info">
                            <h3>Carbon Goals</h3>
                            <p>Set and track your personal carbon reduction targets</p>
                        </div>
                        <button class="btn-secondary small" id="carbonGoalsBtn">Manage</button>
                    </div>
                    <div class="setting-item">
                        <div class="setting-info">
                            <h3>Privacy & Data</h3>
                            <p>Control how your data is used and shared</p>
                        </div>
                        <button class="btn-secondary small" id="privacyDataBtn">Review</button>
                    </div>
                </div>
            </section>

            <!-- Danger Zone -->
            <section class="account-section danger-zone">
                <h2>Logout</h2>
                <p>Sign out of your account and return to the login page.</p>
                <a href="logout.php" class="btn-danger">Logout</a>
            </section>
        </div>
    </div>

    <!-- Calculator Modal -->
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Calculator functions
        function calculateCarbonFootprint(electricity, gas, transport) {
            return (electricity * 0.233) + (gas * 2.04) + (transport * 0.21);
        }

        // Quick calculate button
        const quickCalculateBtn = document.getElementById('quickCalculateBtn');
        const calculatorModal = document.getElementById('calculatorModal');
        const calculatorForm = document.getElementById('calculatorForm');
        const closeModal = document.querySelector('.close');
        const result = document.getElementById('result');
        const resultText = document.getElementById('resultText');

        if (quickCalculateBtn) {
            quickCalculateBtn.addEventListener('click', () => {
                calculatorModal.classList.remove('hidden');
                result.classList.add('hidden');
                calculatorForm.reset();
            });
        }

        if (closeModal) {
            closeModal.addEventListener('click', () => {
                calculatorModal.classList.add('hidden');
            });
        }

        window.addEventListener('click', (e) => {
            if (e.target === calculatorModal) {
                calculatorModal.classList.add('hidden');
            }
        });

        if (calculatorForm) {
            calculatorForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const electricity = parseFloat(document.getElementById('electricity').value);
                const gas = parseFloat(document.getElementById('gas').value);
                const transport = parseFloat(document.getElementById('transport').value);
                
                const carbonFootprint = calculateCarbonFootprint(electricity, gas, transport);
                resultText.textContent = `Your monthly carbon footprint is ${carbonFootprint.toFixed(2)} kg CO₂`;
                result.classList.remove('hidden');
            });
        }

        // Carbon Goals button
        const carbonGoalsBtn = document.getElementById('carbonGoalsBtn');
        if (carbonGoalsBtn) {
            carbonGoalsBtn.addEventListener('click', (e) => {
                e.preventDefault();
                alert('Carbon Goals Manager\n\nSet your annual carbon reduction targets:\n\n• Current Goal: 25% annual reduction\n• Target: 120 kg CO₂/month\n• Progress: 18% achieved\n\nWould you like to adjust your goals?');
            });
        }

        // Privacy & Data button
        const privacyDataBtn = document.getElementById('privacyDataBtn');
        if (privacyDataBtn) {
            privacyDataBtn.addEventListener('click', (e) => {
                e.preventDefault();
                alert('Privacy & Data Settings\n\n✓ Your data is encrypted end-to-end\n✓ We do not sell your personal data\n✓ Data retention: 2 years of history\n\nYour current data sharing:\n• Energy usage data: Stored locally\n• Carbon calculations: Stored locally\n• Consultation requests: Encrypted storage\n\nTo manage or delete your data, please contact support@rolsa.com');
            });
        }
    </script>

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
