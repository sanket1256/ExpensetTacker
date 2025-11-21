# Installation Checklist ✓

Use this checklist to ensure proper setup of the Daily Expense Tracker.

## Pre-Installation

- [ ] XAMPP/WAMP/LAMP installed
- [ ] Project files downloaded/extracted
- [ ] Text editor available (optional, for configuration)

## Database Setup

- [ ] Apache started in XAMPP Control Panel
- [ ] MySQL started in XAMPP Control Panel
- [ ] Opened phpMyAdmin (http://localhost/phpmyadmin)
- [ ] Imported `database.sql` successfully
- [ ] Database `pbl_project` visible in phpMyAdmin
- [ ] Tables `users` and `transactions` created
- [ ] Sample data loaded (optional)

## File Setup

- [ ] Project copied to `C:\xampp\htdocs\expense-tracker`
- [ ] All files present in directory
- [ ] Backend folder contains 10 PHP files
- [ ] Frontend HTML files in root directory

## Configuration

- [ ] Opened `Backend/config.php`
- [ ] Verified database credentials:
  - [ ] DB_HOST = 'localhost'
  - [ ] DB_USER = 'root'
  - [ ] DB_PASS = 'root' (or your password)
  - [ ] DB_NAME = 'pbl_project'
- [ ] Saved changes (if modified)

## Testing

### Landing Page
- [ ] Opened http://localhost/expense-tracker/
- [ ] Page loads without errors
- [ ] "Login" button visible
- [ ] Animations working

### Login/Signup
- [ ] Clicked "Login" button
- [ ] Login page loads
- [ ] Clicked "Create an account"
- [ ] Card flips to signup form
- [ ] Created new account successfully
- [ ] Redirected to login form
- [ ] Logged in with new credentials

### Dashboard
- [ ] Dashboard loads after login
- [ ] User name displayed in navbar
- [ ] Summary cards show ₹0 (for new user)
- [ ] Transaction table empty (for new user)
- [ ] Charts render (may be empty)
- [ ] Filter dropdown present

### Add Transaction
- [ ] Clicked floating "+" button
- [ ] Add transaction page loads
- [ ] Filled all fields:
  - [ ] Selected type (Income/Expense)
  - [ ] Chose date
  - [ ] Entered category
  - [ ] Added description
  - [ ] Entered amount
- [ ] Preview updates as typing
- [ ] Clicked "Save"
- [ ] Redirected to dashboard
- [ ] New transaction appears in table
- [ ] Summary cards updated
- [ ] Charts updated

### Transaction Management
- [ ] Added multiple transactions
- [ ] Transactions appear in table
- [ ] Clicked delete button
- [ ] Confirmed deletion
- [ ] Transaction removed
- [ ] Summary updated

### Filtering
- [ ] Added transactions in different months
- [ ] Selected month from filter dropdown
- [ ] Table shows only selected month
- [ ] Summary reflects filtered data
- [ ] Charts update accordingly

### Logout
- [ ] Clicked "Logout" in navbar
- [ ] Redirected to login page
- [ ] Session cleared
- [ ] Cannot access dashboard without login

## Demo Account Testing (Optional)

If you imported sample data:
- [ ] Logged in with demo@example.com / demo123
- [ ] Dashboard shows sample transactions
- [ ] Summary cards show totals
- [ ] Charts display data
- [ ] Can add new transactions
- [ ] Can delete transactions

## Browser Compatibility

Test in multiple browsers:
- [ ] Google Chrome
- [ ] Mozilla Firefox
- [ ] Microsoft Edge
- [ ] Safari (if on Mac)

## Common Issues Resolved

- [ ] No "Database connection failed" error
- [ ] No "Page not found" errors
- [ ] No blank pages
- [ ] No JavaScript console errors (F12)
- [ ] Charts loading properly
- [ ] Forms submitting correctly

## Security Checks

- [ ] Passwords are hashed in database (not plain text)
- [ ] Cannot access dashboard.php without login
- [ ] Each user sees only their own transactions
- [ ] SQL injection prevented (prepared statements)
- [ ] Session working properly

## Performance Checks

- [ ] Pages load quickly (< 2 seconds)
- [ ] No lag when adding transactions
- [ ] Charts render smoothly
- [ ] Animations smooth (not choppy)
- [ ] No memory leaks in browser

## Final Verification

- [ ] All features working as expected
- [ ] No errors in browser console
- [ ] No PHP errors displayed
- [ ] Data persists after logout/login
- [ ] Multiple users can use simultaneously

## Documentation Review

- [ ] Read README.md
- [ ] Read SETUP.md
- [ ] Read PROJECT_STRUCTURE.md
- [ ] Understand file organization
- [ ] Know how to customize

## Backup & Maintenance

- [ ] Database backed up
- [ ] Project files backed up
- [ ] Know how to restore database
- [ ] Know how to update configuration

## Next Steps

After completing this checklist:

1. **Customize the application:**
   - Change colors in CSS
   - Add more categories
   - Modify validation rules

2. **Add features:**
   - Edit transaction functionality
   - Export to CSV/PDF
   - Budget alerts
   - Recurring transactions

3. **Deploy (optional):**
   - Move to production server
   - Update database credentials
   - Enable HTTPS
   - Set up backups

4. **Share with team:**
   - Provide login credentials
   - Share documentation
   - Train users

## Troubleshooting Reference

If any checkbox fails, refer to:
- **SETUP.md** - Step-by-step installation
- **README.md** - Troubleshooting section
- **PROJECT_STRUCTURE.md** - File descriptions

## Support

For issues not covered in documentation:
1. Check browser console (F12) for errors
2. Check Apache error logs in XAMPP
3. Verify database connection in phpMyAdmin
4. Review PHP error logs

---

**Installation Date:** _______________

**Installed By:** _______________

**Notes:**
_________________________________
_________________________________
_________________________________
