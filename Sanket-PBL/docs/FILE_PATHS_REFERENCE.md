# File Paths Reference

## All File Links Verified ✓

### Frontend to Backend Links

**public/login.html:**
- Login form: `action="../Backend/login.php"` ✓
- Signup form: `action="../Backend/signup.php"` ✓
- Home button: `window.location.href='index.html'` ✓

**public/add-expense.html:**
- Save transaction: `fetch('../Backend/add-expense.php')` ✓
- Dashboard button: `window.location.href='../Backend/dashboard.php'` ✓

**public/index.html:**
- CSS: `href="css/style.css"` ✓
- Login button: `window.location.href='login.html'` ✓
- Start button: `window.location.href='login.html'` ✓

### Backend to Frontend Links

**Backend/login.php:**
- Success: `window.location.href='dashboard.php'` ✓
- Error: `window.location.href='../public/login.html'` ✓

**Backend/signup.php:**
- Success: `window.location.href='../public/login.html'` ✓
- Error: `window.location.href='../public/login.html'` ✓

**Backend/logout.php:**
- Redirect: `header("Location: ../public/login.html")` ✓

**Backend/add-expense.php:**
- Success: `window.location.href='dashboard.php'` ✓
- Error: `window.location.href='../public/add-expense.html'` ✓

**Backend/config.php:**
- requireLogin(): `header("Location: ../public/login.html")` ✓

**Backend/dashboard.php:**
- Add button: `window.location.href='../public/add-expense.html'` ✓
- Logout: `onclick="window.location.href='logout.php'"` ✓
- Fetch API: `fetch('get-transactions.php')` ✓
- Delete API: `fetch('delete-transaction.php')` ✓

### Backend API Endpoints

**Backend/get-transactions.php:**
- Called from: `Backend/dashboard.php` ✓
- Returns: JSON data ✓

**Backend/delete-transaction.php:**
- Called from: `Backend/dashboard.php` ✓
- Returns: JSON data ✓

**Backend/update-transaction.php:**
- Ready for future use ✓
- Returns: JSON data ✓

## Entry Points

### Main Entry
- Root: `index.php` → redirects to `public/index.html` ✓
- Public: `public/index.html` → Landing page ✓

### User Flow
1. `public/index.html` (Landing)
2. `public/login.html` (Login/Signup)
3. `Backend/dashboard.php` (Dashboard - after login)
4. `public/add-expense.html` (Add transaction)
5. Back to `Backend/dashboard.php`

## Static Assets

**CSS:**
- Location: `public/css/style.css` ✓
- Used by: `public/index.html` ✓

**JavaScript:**
- Inline in HTML files ✓
- No external JS files needed ✓

**Images/Icons:**
- Folder ready: `public/assets/` ✓
- Currently empty (ready for future use)

## Database

**Location:** `database.sql` (root folder) ✓
**Import to:** phpMyAdmin ✓

## Documentation

All in `docs/` folder:
- README.md ✓
- SETUP.md ✓
- QUICK_START.md ✓
- INSTALLATION_CHECKLIST.md ✓
- PROJECT_STRUCTURE.md ✓
- UPDATED_STRUCTURE.md ✓
- FILE_PATHS_REFERENCE.md (this file) ✓

## Removed Files

✓ `public/index.php` - Redundant
✓ `public/dashboard.html` - Using `Backend/dashboard.php` instead
✓ `Backend/database.sql` - Duplicate (kept in root)
✓ Dead code in `public/login.html` - Removed unused fetch code

## Path Patterns

**Frontend → Backend:**
```
../Backend/filename.php
```

**Backend → Frontend:**
```
../public/filename.html
```

**Frontend → Frontend:**
```
filename.html (same folder)
css/style.css (subfolder)
```

**Backend → Backend:**
```
filename.php (same folder)
```

## Testing Checklist

- [ ] Landing page loads with CSS
- [ ] Login page loads
- [ ] Can signup new user
- [ ] Can login
- [ ] Dashboard loads after login
- [ ] Can add transaction
- [ ] Transaction appears in dashboard
- [ ] Can delete transaction
- [ ] Logout works
- [ ] All redirects work correctly

## Common Issues Fixed

✓ Removed reference to non-existent `script.js`
✓ Removed duplicate database file
✓ Removed unused static dashboard
✓ Removed dead JavaScript code
✓ Fixed all relative paths
✓ Verified all form actions
✓ Verified all API endpoints

## Security Notes

- All PHP files use prepared statements ✓
- Session management in place ✓
- Input sanitization implemented ✓
- Password hashing enabled ✓
- User data isolation enforced ✓

## All Links Status: ✅ VERIFIED
