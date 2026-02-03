<?php
require_once 'config.php';
requireLogin();

$user_id = getCurrentUserId();

// Handle form submission for adding energy data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_data'])) {
    $electricity = floatval($_POST['electricity'] ?? 0);
    $gas = floatval($_POST['gas'] ?? 0);
    $transport = floatval($_POST['transport'] ?? 0);
    $month = escapeString($_POST['month'] ?? '');
    
    if ($electricity > 0 || $gas > 0 || $transport > 0) {
        // Calculate carbon and energy
        $carbon_emissions = ($electricity * 0.233) + ($gas * 2.04) + ($transport * 0.21);
        $energy_consumption = $electricity + ($gas * 10.68) + ($transport * 0.12);
        
        // Check if data exists for this month
        $check_sql = "SELECT energy_data_id FROM EnergyData WHERE user_id = ? AND month = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("is", $user_id, $month);
        $check_stmt->execute();
        $existing = $check_stmt->get_result()->fetch_assoc();
        $check_stmt->close();
        
        if ($existing) {
            // Update existing data
            $sql = "UPDATE EnergyData 
                    SET electricity_usage = ?, gas_usage = ?, transport_miles = ?, 
                        carbon_emissions = ?, energy_consumption = ?
                    WHERE user_id = ? AND month = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("dddddis", $electricity, $gas, $transport, $carbon_emissions, $energy_consumption, $user_id, $month);
        } else {
            // Insert new data
            $sql = "INSERT INTO EnergyData (user_id, month, electricity_usage, gas_usage, transport_miles, carbon_emissions, energy_consumption)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isddddd", $user_id, $month, $electricity, $gas, $transport, $carbon_emissions, $energy_consumption);
        }
        
        if ($stmt->execute()) {
            $success = "Data saved successfully!";
        } else {
            $error = "Error saving data: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Fetch energy data for charts
$sql = "SELECT month, electricity_usage, gas_usage, transport_miles, carbon_emissions, energy_consumption 
        FROM EnergyData WHERE user_id = ? ORDER BY month DESC LIMIT 12";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$months = [];
$carbonData = [];
$energyData = [];

while ($row = $result->fetch_assoc()) {
    $date = new DateTime($row['month']);
    $label = $date->format('M y');
    array_unshift($months, $label);
    array_unshift($carbonData, round($row['carbon_emissions']));
    array_unshift($energyData, round($row['energy_consumption']));
}

$stmt->close();

// Calculate totals
$sql = "SELECT 
            ROUND(SUM(carbon_emissions), 2) as total_carbon,
            ROUND(SUM(energy_consumption), 2) as total_energy,
            ROUND(AVG(carbon_emissions), 2) as avg_carbon
        FROM EnergyData WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totals = $stmt->get_result()->fetch_assoc();
$stmt->close();

$totalCarbon = $totals['total_carbon'] ?? 0;
$totalEnergy = $totals['total_energy'] ?? 0;
$avgCarbon = $totals['avg_carbon'] ?? 0;

$chartDataJson = json_encode([
    'labels' => $months,
    'carbon' => $carbonData,
    'energy' => $energyData
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rolsa Technologies</title>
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
                <li><a href="notifications.php" class="nav-link">Notifications</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="page-container">
        <h1>Dashboard</h1>
        <a href="account.php" class="btn-secondary">Return to Account</a>
        
        <!-- Data Input Section -->
        <div class="data-input-section">
            <h2>Enter Your Monthly Data</h2>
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
            
            <form method="POST" action="" class="data-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="electricity">Electricity Usage (kWh):</label>
                        <input type="number" id="electricity" name="electricity" min="0" step="0.1" placeholder="e.g., 300" required>
                    </div>
                    <div class="form-group">
                        <label for="gas">Gas Usage (m³):</label>
                        <input type="number" id="gas" name="gas" min="0" step="0.1" placeholder="e.g., 50" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="transport">Transport (miles):</label>
                        <input type="number" id="transport" name="transport" min="0" step="0.1" placeholder="e.g., 200" required>
                    </div>
                    <div class="form-group">
                        <label for="month">Month:</label>
                        <input type="month" id="month" name="month" required>
                    </div>
                </div>
                <input type="hidden" name="add_data" value="1">
                <button type="submit" class="btn-primary">Add Data Point</button>
            </form>
        </div>
        
        <div class="dashboard-grid">
            <div class="chart-container">
                <h2>Carbon Emissions</h2>
                <canvas id="carbonChart"></canvas>
                <div class="chart-legend">
                    <span class="legend-item">
                        <span class="legend-color" style="background-color: #4CAF50;"></span>
                        Carbon Emissions
                    </span>
                </div>
            </div>

            <div class="chart-container">
                <h2>Energy Consumption</h2>
                <canvas id="energyChart"></canvas>
                <div class="chart-legend">
                    <span class="legend-item">
                        <span class="legend-color" style="background-color: #4CAF50;"></span>
                        Energy Consumption
                    </span>
                </div>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-box">
                <h3>Total Carbon Emissions</h3>
                <p class="stat-value"><?php echo round($totalCarbon); ?> kg CO₂</p>
            </div>
            <div class="stat-box">
                <h3>Total Energy Used</h3>
                <p class="stat-value"><?php echo round($totalEnergy); ?> kWh</p>
            </div>
            <div class="stat-box">
                <h3>Monthly Average</h3>
                <p class="stat-value"><?php echo round($avgCarbon); ?> kg CO₂</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let carbonChart = null;
        let energyChart = null;
        
        const chartData = <?php echo $chartDataJson; ?>;

        // Set default month to current
        function setDefaultMonth() {
            const monthInput = document.getElementById('month');
            if (monthInput && !monthInput.value) {
                const today = new Date();
                const year = today.getFullYear();
                const month = String(today.getMonth() + 1).padStart(2, '0');
                monthInput.value = `${year}-${month}`;
            }
        }

        // Initialize charts
        function initCharts() {
            const carbonCtx = document.getElementById('carbonChart');
            const energyCtx = document.getElementById('energyChart');
            
            if (!carbonCtx || !energyCtx) return;
            
            if (carbonChart) carbonChart.destroy();
            if (energyChart) energyChart.destroy();
            
            carbonChart = new Chart(carbonCtx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Carbon Emissions (kg CO₂)',
                        data: chartData.carbon,
                        borderColor: '#4CAF50',
                        backgroundColor: 'rgba(76, 175, 80, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#4CAF50',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value + ' kg';
                                }
                            }
                        }
                    }
                }
            });
            
            energyChart = new Chart(energyCtx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Energy Consumption (kWh)',
                        data: chartData.energy,
                        borderColor: '#4CAF50',
                        backgroundColor: 'rgba(76, 175, 80, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#4CAF50',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value + ' kWh';
                                }
                            }
                        }
                    }
                }
            });
        }

        // Load on page load
        window.addEventListener('load', () => {
            setDefaultMonth();
            initCharts();
        });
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
