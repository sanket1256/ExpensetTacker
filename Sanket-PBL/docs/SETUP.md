# Quick Setup Guide

## Step-by-Step Installation

### 1. Install XAMPP
Download and install XAMPP from: https://www.apachefriends.org/

### 2. Start Services
- Open XAMPP Control Panel
- Start **Apache** and **MySQL**

### 3. Setup Database
**Option A: Using phpMyAdmin (Recommended)**
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click "Import" tab
3. Click "Choose File" and select `database.sql`
4. Click "Go" button at the bottom
5. Wait for success message

**Option B: Using Command Line**
```bash
# Navigate to MySQL bin directory
cd C:\xampp\mysql\bin

# Import database
mysql -u root -p < path\to\database.sql
# Press Enter when asked for password (default is empty)
```

### 4. Copy Project Files
Copy the entire project folder to:
```
C:\xampp\htdocs\expense-tracker
```

### 5. Configure Database (if needed)
If your MySQL password is different from 'root':
1. Open `Backend/config.php`
2. Change line 4:
```php
define('DB_PASS', 'your_password_here');
```

### 6. Access the Application
Open your browser and visit:
```
http://localhost/expense-tracker/
```

## Default Demo Account
- **Email:** demo@example.com
- **Password:** demo123

## Troubleshooting

### "Database connection failed"
- Make sure MySQL is running in XAMPP
- Check database credentials in `Backend/config.php`
- Verify database `pbl_project` exists in phpMyAdmin

### "Page not found" or "404 Error"
- Ensure Apache is running
- Check project is in `C:\xampp\htdocs\expense-tracker`
- Try: `http://localhost/expense-tracker/index.html`

### "Cannot login"
- Clear browser cache (Ctrl + Shift + Delete)
- Check if user exists in database
- Try demo account credentials

### Charts not showing
- Check browser console for errors (F12)
- Ensure internet connection (Chart.js loads from CDN)

## Testing the Application

1. **Landing Page:** `http://localhost/expense-tracker/`
2. **Login:** Click "Login" button
3. **Signup:** Click "Create an account"
4. **Dashboard:** After login, you'll see the dashboard
5. **Add Transaction:** Click the floating "+" button

## File Structure
```
expense-tracker/
├── Backend/              # PHP backend files
│   ├── config.php       # Main configuration
│   ├── dashboard.php    # Main dashboard (use this)
│   └── *.php           # Other backend files
├── index.html           # Landing page
├── login.html           # Login/Signup page
├── add-expense.html     # Add transaction form
├── database.sql         # Database schema
├── README.md            # Full documentation
└── SETUP.md            # This file
```

## Important Notes

- Always use `Backend/dashboard.php` (not `dashboard.html`)
- The dashboard fetches data from MySQL database
- All transactions are stored in the database
- Each user can only see their own transactions

## Next Steps

After successful setup:
1. Create your own account
2. Add some transactions
3. Explore the charts and filters
4. Customize the application as needed

## Need Help?

Check the full documentation in `README.md` for:
- API endpoints
- Database schema
- Security features
- Future enhancements
