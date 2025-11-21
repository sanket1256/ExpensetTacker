# Project Structure

## Directory Layout

```
expense-tracker/
│
├── Backend/                          # PHP Backend Files
│   ├── config.php                   # Database config & helper functions
│   ├── db.php                       # Legacy DB connection (redirects to config.php)
│   ├── login.php                    # User login handler
│   ├── signup.php                   # User registration handler
│   ├── logout.php                   # Logout handler
│   ├── dashboard.php                # Main dashboard (USE THIS)
│   ├── add-expense.php              # Add transaction handler
│   ├── get-transactions.php         # Fetch transactions API (JSON)
│   ├── delete-transaction.php       # Delete transaction API (JSON)
│   └── update-transaction.php       # Update transaction API (JSON)
│
├── Frontend Files (Root)
│   ├── index.html                   # Landing page
│   ├── login.html                   # Login/Signup page with flip animation
│   ├── dashboard.html               # Static dashboard (not used - use Backend/dashboard.php)
│   ├── add-expense.html             # Add transaction form (multi-step)
│   └── style.css                    # Main stylesheet for landing page
│
├── Documentation
│   ├── README.md                    # Complete project documentation
│   ├── SETUP.md                     # Quick setup guide
│   └── PROJECT_STRUCTURE.md         # This file
│
├── Database
│   └── database.sql                 # Database schema & sample data
│
└── Configuration
    └── .gitignore                   # Git ignore rules
```

## File Descriptions

### Backend Files

**config.php**
- Central configuration file
- Database connection function
- Authentication helpers (isLoggedIn, requireLogin)
- Input sanitization function
- Session management

**login.php**
- Handles user login POST requests
- Validates credentials using prepared statements
- Sets session variables on success
- Redirects to dashboard.php

**signup.php**
- Handles user registration
- Checks for duplicate emails
- Hashes passwords using password_hash()
- Creates new user account

**dashboard.php** ⭐ MAIN FILE
- Protected page (requires login)
- Displays user transactions
- Shows summary cards (Income, Expense, Balance)
- Renders charts using Chart.js
- Fetches data from get-transactions.php

**add-expense.php**
- Handles transaction creation
- Validates and sanitizes input
- Inserts into database using prepared statements
- Redirects back to dashboard

**get-transactions.php**
- JSON API endpoint
- Returns user's transactions
- Supports month filtering
- Protected (requires login)

**delete-transaction.php**
- JSON API endpoint
- Deletes transaction by ID
- Verifies ownership before deletion
- Returns success/error JSON

**update-transaction.php**
- JSON API endpoint
- Updates existing transaction
- Verifies ownership before update
- Returns success/error JSON

### Frontend Files

**index.html**
- Landing page with hero section
- Animated UI elements
- Custom cursor effect
- Links to login page

**login.html**
- Dual-purpose login/signup page
- 3D flip card animation
- Gradient background with floating shapes
- Form validation

**add-expense.html**
- Multi-step transaction form
- Live preview of transaction
- Animated transitions
- Submits to Backend/add-expense.php

**dashboard.html**
- Static version (not used in production)
- Use Backend/dashboard.php instead
- Kept for reference

**style.css**
- Styles for landing page
- Color palette definitions
- Animations and transitions
- Responsive design rules

### Database

**database.sql**
- Creates `pbl_project` database
- Creates `users` table
- Creates `transactions` table
- Includes sample data (demo user + transactions)
- Sets up foreign keys and indexes

## Data Flow

### User Registration Flow
```
login.html (signup form)
    ↓ POST
Backend/signup.php
    ↓ INSERT
MySQL (users table)
    ↓ redirect
login.html (login form)
```

### User Login Flow
```
login.html (login form)
    ↓ POST
Backend/login.php
    ↓ SELECT + verify
MySQL (users table)
    ↓ session created
Backend/dashboard.php
```

### Add Transaction Flow
```
add-expense.html (form)
    ↓ POST
Backend/add-expense.php
    ↓ INSERT
MySQL (transactions table)
    ↓ redirect
Backend/dashboard.php
```

### View Transactions Flow
```
Backend/dashboard.php (loads)
    ↓ fetch()
Backend/get-transactions.php
    ↓ SELECT
MySQL (transactions table)
    ↓ JSON response
JavaScript renders table + charts
```

### Delete Transaction Flow
```
Backend/dashboard.php (delete button)
    ↓ fetch() POST
Backend/delete-transaction.php
    ↓ DELETE
MySQL (transactions table)
    ↓ JSON response
JavaScript refreshes data
```

## Security Measures

1. **SQL Injection Prevention**
   - All queries use prepared statements
   - No direct string interpolation

2. **Password Security**
   - Passwords hashed with password_hash()
   - Uses bcrypt algorithm
   - Never stored in plain text

3. **Session Management**
   - Session-based authentication
   - Protected pages check login status
   - Session destroyed on logout

4. **Input Sanitization**
   - sanitize() function in config.php
   - Strips HTML tags
   - Trims whitespace

5. **User Data Isolation**
   - All queries filter by user_id
   - Users can only access their own data
   - Foreign key constraints enforce relationships

## Database Schema

### users
| Column | Type | Constraints |
|--------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| name | VARCHAR(100) | NOT NULL |
| email | VARCHAR(100) | UNIQUE, NOT NULL |
| password | VARCHAR(255) | NOT NULL |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

### transactions
| Column | Type | Constraints |
|--------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| user_id | INT | FOREIGN KEY → users(id) |
| date | DATE | NOT NULL |
| type | ENUM | 'Income' or 'Expense' |
| category | VARCHAR(50) | NOT NULL |
| description | TEXT | - |
| amount | DECIMAL(10,2) | NOT NULL |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |
| updated_at | TIMESTAMP | ON UPDATE CURRENT_TIMESTAMP |

## Key Features by File

### Authentication
- login.html + Backend/login.php
- Backend/signup.php
- Backend/logout.php
- Backend/config.php (session helpers)

### Transaction Management
- add-expense.html + Backend/add-expense.php
- Backend/get-transactions.php
- Backend/delete-transaction.php
- Backend/update-transaction.php

### Data Visualization
- Backend/dashboard.php (Chart.js integration)
- Bar chart for category-wise expenses
- Pie chart for income vs expense

### UI/UX
- Animated landing page (index.html)
- Flip card login (login.html)
- Multi-step form (add-expense.html)
- Responsive design (all files)

## Important Notes

1. **Use Backend/dashboard.php** - Not dashboard.html
2. **All paths are relative** - Works in any htdocs subdirectory
3. **Session required** - Most backend files check authentication
4. **JSON APIs** - get-transactions, delete-transaction, update-transaction return JSON
5. **Form handlers** - login, signup, add-expense return HTML with JavaScript redirects

## Customization Points

- **Colors:** Edit CSS variables in style.css and inline styles
- **Database:** Modify Backend/config.php for credentials
- **Categories:** Add predefined categories in add-expense.html
- **Charts:** Customize Chart.js options in dashboard.php
- **Validation:** Add more rules in backend PHP files
