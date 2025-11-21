# Daily Expense Tracker

A full-stack web application for tracking daily income and expenses with beautiful UI and data visualization.

## Features

- User authentication (Login/Signup)
- Add, view, and delete transactions
- Filter transactions by month
- Visual charts (Bar chart for category-wise expenses, Pie chart for income vs expense)
- Responsive design with animated UI
- Secure backend with prepared statements

## Tech Stack

**Frontend:**
- HTML5, CSS3, JavaScript
- Chart.js for data visualization
- Responsive design with animations

**Backend:**
- PHP 7.4+
- MySQL Database
- Session-based authentication

## Project Structure

```
expense-tracker/
├── Backend/
│   ├── config.php              # Database configuration & helper functions
│   ├── db.php                  # Legacy DB connection (uses config.php)
│   ├── login.php               # User login handler
│   ├── signup.php              # User registration handler
│   ├── logout.php              # Logout handler
│   ├── dashboard.php           # Main dashboard page
│   ├── add-expense.php         # Add transaction handler
│   ├── get-transactions.php    # Fetch transactions API
│   ├── delete-transaction.php  # Delete transaction API
│   └── update-transaction.php  # Update transaction API
├── index.html                  # Landing page
├── login.html                  # Login/Signup page
├── dashboard.html              # Dashboard (static version)
├── add-expense.html            # Add transaction form
├── style.css                   # Main stylesheet
├── database.sql                # Database schema & sample data
└── README.md                   # This file
```

## Installation

### 1. Prerequisites
- XAMPP/WAMP/LAMP (Apache + MySQL + PHP)
- Web browser

### 2. Database Setup

1. Start Apache and MySQL from XAMPP/WAMP control panel
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Import the database:
   - Click "Import" tab
   - Choose `database.sql` file
   - Click "Go"

Alternatively, run this command in MySQL:
```bash
mysql -u root -p < database.sql
```

### 3. Configuration

Edit `Backend/config.php` if your database credentials are different:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'root');  // Change if needed
define('DB_NAME', 'pbl_project');
```

### 4. Run the Application

1. Copy the project folder to your web server directory:
   - XAMPP: `C:\xampp\htdocs\expense-tracker`
   - WAMP: `C:\wamp64\www\expense-tracker`

2. Open your browser and navigate to:
   ```
   http://localhost/expense-tracker/
   ```

## Usage

### First Time Setup

1. Visit the landing page: `http://localhost/expense-tracker/`
2. Click "Login" button
3. Click "Create an account" to sign up
4. Fill in your details and click "Sign Up"
5. Login with your credentials

### Demo Account

If you imported the sample data, you can use:
- **Email:** demo@example.com
- **Password:** demo123

### Adding Transactions

1. From the dashboard, click the floating "+" button
2. Fill in the transaction details:
   - Select Income or Expense
   - Choose date
   - Enter category
   - Add description
   - Enter amount
3. Click "Save"

### Viewing & Managing

- View all transactions in the dashboard table
- Filter by month using the dropdown
- Delete transactions using the delete button
- View visual charts for spending analysis

## Security Features

- Password hashing using PHP's `password_hash()`
- Prepared statements to prevent SQL injection
- Session-based authentication
- Input sanitization
- User-specific data isolation

## Database Schema

### Users Table
```sql
id (INT, PRIMARY KEY, AUTO_INCREMENT)
name (VARCHAR 100)
email (VARCHAR 100, UNIQUE)
password (VARCHAR 255)
created_at (TIMESTAMP)
```

### Transactions Table
```sql
id (INT, PRIMARY KEY, AUTO_INCREMENT)
user_id (INT, FOREIGN KEY)
date (DATE)
type (ENUM: 'Income', 'Expense')
category (VARCHAR 50)
description (TEXT)
amount (DECIMAL 10,2)
created_at (TIMESTAMP)
updated_at (TIMESTAMP)
```

## API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/Backend/login.php` | POST | User login |
| `/Backend/signup.php` | POST | User registration |
| `/Backend/logout.php` | GET | User logout |
| `/Backend/add-expense.php` | POST | Add transaction |
| `/Backend/get-transactions.php` | GET | Fetch transactions |
| `/Backend/delete-transaction.php` | POST | Delete transaction |
| `/Backend/update-transaction.php` | POST | Update transaction |

## Troubleshooting

**Database connection failed:**
- Check if MySQL is running
- Verify database credentials in `Backend/config.php`
- Ensure database `pbl_project` exists

**Page not found:**
- Check if Apache is running
- Verify project is in correct directory
- Check file paths are correct

**Login not working:**
- Clear browser cache and cookies
- Check if session is enabled in PHP
- Verify user exists in database

## Future Enhancements

- [ ] Edit transaction functionality
- [ ] Export data to CSV/PDF
- [ ] Budget setting and alerts
- [ ] Recurring transactions
- [ ] Multiple currency support
- [ ] Mobile app version

## Credits

Developed as a Computer Engineering Mini Project

## License

Free to use for educational purposes
