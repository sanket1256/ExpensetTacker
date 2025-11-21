-- =============================================
-- Daily Expense Tracker Database Setup
-- =============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS pbl_project;
USE pbl_project;

-- =============================================
-- Users Table
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Transactions Table
-- =============================================
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    date DATE NOT NULL,
    type ENUM('Income', 'Expense') NOT NULL DEFAULT 'Expense',
    category VARCHAR(50) NOT NULL,
    description TEXT,
    amount DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_date (user_id, date),
    INDEX idx_type (type),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Sample Data (Optional - Remove if not needed)
-- =============================================

-- Sample User (Password: demo123)
INSERT INTO users (name, email, password) VALUES 
('Demo User', 'demo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample Transactions for Demo User
INSERT INTO transactions (user_id, date, type, category, description, amount) VALUES
(1, '2025-11-01', 'Income', 'Salary', 'Monthly salary', 50000.00),
(1, '2025-11-05', 'Expense', 'Food', 'Grocery shopping', 3500.00),
(1, '2025-11-08', 'Expense', 'Transport', 'Fuel', 2000.00),
(1, '2025-11-10', 'Expense', 'Entertainment', 'Movie tickets', 800.00),
(1, '2025-11-12', 'Income', 'Freelance', 'Web design project', 15000.00),
(1, '2025-11-15', 'Expense', 'Bills', 'Electricity bill', 1500.00),
(1, '2025-11-18', 'Expense', 'Shopping', 'Clothes', 4000.00),
(1, '2025-11-20', 'Expense', 'Food', 'Restaurant', 1200.00);

-- =============================================
-- End of Database Setup
-- =============================================
