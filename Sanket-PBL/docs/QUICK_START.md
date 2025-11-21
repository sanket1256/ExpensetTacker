# Quick Start Guide

## 🚀 Get Started in 5 Minutes

### Step 1: Install XAMPP
Download from: https://www.apachefriends.org/
Install and start **Apache** and **MySQL**

### Step 2: Import Database
1. Open: `http://localhost/phpmyadmin`
2. Click "Import" → Choose `database.sql`
3. Click "Go"

### Step 3: Copy Project
Copy the `expense-tracker` folder to:
```
C:\xampp\htdocs\expense-tracker
```

### Step 4: Access Application
Open browser and visit:
```
http://localhost/expense-tracker/
```
or
```
http://localhost/expense-tracker/public/
```

### Step 5: Login
Use demo account:
- **Email:** demo@example.com
- **Password:** demo123

Or create your own account!

## 📁 Project Structure

```
expense-tracker/
├── Backend/          # PHP files (server-side)
├── public/           # HTML/CSS files (client-side)
│   ├── css/         # Stylesheets
│   ├── js/          # JavaScript (future)
│   └── assets/      # Images (future)
├── docs/            # Documentation
├── database.sql     # Import this first!
└── index.php        # Auto-redirects to public/
```

## 🔗 Important URLs

| Page | URL |
|------|-----|
| Landing | `http://localhost/expense-tracker/public/` |
| Login | `http://localhost/expense-tracker/public/login.html` |
| Dashboard | `http://localhost/expense-tracker/Backend/dashboard.php` |
| Add Transaction | `http://localhost/expense-tracker/public/add-expense.html` |

## ✅ Features

- ✓ User authentication (signup/login)
- ✓ Add income & expenses
- ✓ View transaction history
- ✓ Filter by month
- ✓ Visual charts (Bar & Pie)
- ✓ Delete transactions
- ✓ Responsive design

## 🔧 Configuration

If your MySQL password is different:
1. Open `Backend/config.php`
2. Change line 5: `define('DB_PASS', 'your_password');`

## 📖 Full Documentation

For detailed information, see:
- `docs/README.md` - Complete documentation
- `docs/SETUP.md` - Detailed setup guide
- `docs/UPDATED_STRUCTURE.md` - Project structure
- `docs/INSTALLATION_CHECKLIST.md` - Verification checklist

## 🆘 Troubleshooting

**Database connection failed:**
- Check MySQL is running in XAMPP
- Verify credentials in `Backend/config.php`

**Page not found:**
- Check project is in `C:\xampp\htdocs\expense-tracker`
- Verify Apache is running

**CSS not loading:**
- Clear browser cache (Ctrl + Shift + Delete)
- Check file path: `public/css/style.css`

## 🎯 Next Steps

1. Create your account
2. Add some transactions
3. Explore the dashboard
4. Check out the charts
5. Customize as needed!

---

**Need help?** Check the full documentation in the `docs/` folder.
