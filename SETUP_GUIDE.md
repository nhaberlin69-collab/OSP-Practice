# Rolsa Technologies - PHP Setup Guide

## Database Setup

### Step 1: Create the Database
1. Open XAMPP and start Apache and MySQL
2. Go to `http://localhost/phpmyadmin`
3. Copy and paste the following SQL and execute it:

```sql
-- Create the main database
CREATE DATABASE IF NOT EXISTS RolsaTechnologies;
USE RolsaTechnologies;

-- Users Table (for login/account management)
CREATE TABLE Users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Consultations Table (for booking consultations)
CREATE TABLE Consultations (
    consultation_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(500),
    service_type VARCHAR(100),
    preferred_date DATE NOT NULL,
    preferred_time TIME NOT NULL,
    additional_info TEXT,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(user_id)
);

-- Energy Data Table (for dashboard carbon footprint & energy tracking)
CREATE TABLE EnergyData (
    energy_data_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    month DATE NOT NULL,
    electricity_usage DECIMAL(10, 2),
    gas_usage DECIMAL(10, 2),
    transport_miles DECIMAL(10, 2),
    carbon_emissions DECIMAL(10, 2),
    energy_consumption DECIMAL(10, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(user_id),
    UNIQUE KEY unique_user_month (user_id, month)
);

-- Notifications Table
CREATE TABLE Notifications (
    notification_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(user_id)
);

-- Create indexes for better performance
CREATE INDEX idx_users_email ON Users(email);
CREATE INDEX idx_consultations_user ON Consultations(user_id);
CREATE INDEX idx_consultations_status ON Consultations(status);
CREATE INDEX idx_energy_user ON EnergyData(user_id);
CREATE INDEX idx_energy_month ON EnergyData(month);
CREATE INDEX idx_notifications_user ON Notifications(user_id);
CREATE INDEX idx_notifications_read ON Notifications(is_read);
```

### Step 2: Create a Test User
Execute this SQL to create a test user (password: 'password'):

```sql
INSERT INTO Users (email, password_hash, full_name) 
VALUES ('test@example.com', '$2y$10$XP0K4RaCo.TaL9B7i0bj1uDRSfE5u/C9zL7TKq5j1Q8gF7OZGVjMm', 'Test User');
```

## Files Created

### Configuration
- **config.php** - Database connection and helper functions

### Pages
- **login.php** - Login page (authentication with database)
- **index.php** - Home page
- **account.php** - Account page with user stats
- **dashboard.php** - Carbon footprint dashboard with data storage
- **consultation.php** - Book consultations (saves to database)
- **notifications.php** - View notifications and consultations
- **education.php** - Green energy education
- **about.php** - About Rolsa Technologies
- **logout.php** - Logout functionality

## Running the Application

1. Place all files in: `C:\xampp\htdocs\OSP practice\`
2. Start XAMPP (Apache + MySQL)
3. Go to: `http://localhost/OSP%20practice/login.php`
4. Login with: 
   - Email: `test@example.com`
   - Password: `password`

## Features

✅ User authentication with secure password hashing
✅ Energy data tracking and storage
✅ Carbon footprint calculations saved to database
✅ Consultation booking system
✅ Notifications system
✅ Session-based security
✅ All forms submit to database

## Notes

- All passwords are hashed using bcrypt (PHP's password_hash)
- Sessions are used to track logged-in users
- Database queries use prepared statements to prevent SQL injection
- All user input is escaped for security
