# 🔧 WarmBee Setup & Migration Guide

## Quick Start

### 1. Database Setup (Required)
Your database needs to be set up with the `cm_2fa_secret` column. Follow these steps:

#### Option A: Fresh Installation
If you're starting fresh:
1. Create a new database called `warmbee_db`
2. Import the updated SQL file:
   ```sql
   mysql -u root -p warmbee_db < database/warmbee_db.sql
   ```

#### Option B: Existing Installation (Migration)
If you already have the database:
1. **Via Browser**: Visit `http://localhost/BSIT2A_WarmBee/migrate.php`
   - This will automatically add the missing `cm_2fa_secret` column
   
2. **Via MySQL Command Line**:
   ```sql
   ALTER TABLE tbl_comanager ADD COLUMN IF NOT EXISTS cm_2fa_secret varchar(255) DEFAULT NULL;
   ```

### 2. Verify Installation
Visit: `http://localhost/BSIT2A_WarmBee/verify.php`
- This checks all tables and columns
- Confirms the database is properly configured

### 3. Start Using WarmBee
Visit: `http://localhost/BSIT2A_WarmBee/public/index.php?page=welcome`

---

## What Was Fixed

### Issue
```
Fatal error: Uncaught PDOException: SQLSTATE[42S22]: Column not found: 
1054 Unknown column 'cm_2fa_secret' in 'field list'
```

### Solution
- Updated `database/warmbee_db.sql` to include the `cm_2fa_secret` column
- This column is used for 2-Factor Authentication (TOTP/Google Authenticator)
- Added migration scripts for existing databases

### Files Modified
- `database/warmbee_db.sql` - Updated schema with `cm_2fa_secret` column
- `migrate.php` - New migration script (run via browser)
- `verify.php` - New verification script (run via browser)

---

## Database Schema Summary

### tbl_comanager Table
```
Column                   | Type             | Purpose
------------------------|------------------|------------------
cm_id                   | int(11)          | Primary key
cm_FirstName            | varchar(100)     | Manager first name
cm_LastName             | varchar(100)     | Manager last name
cm_Email                | varchar(150)     | Unique email
cm_Password             | varchar(255)     | Hashed password
cm_PhoneNumber          | varchar(20)      | Optional phone
cm_PhotoURL             | text             | Optional profile photo
cm_2fa_enabled          | tinyint(1)       | 2FA status (0/1)
cm_2fa_secret           | varchar(255)     | TOTP secret key ✨ (NEW)
cm_DateAdded            | datetime         | Account creation date
```

---

## Testing the Application

1. **Register a Manager**
   - Go to welcome page → Sign Up
   - Fill in manager details
   - Create account

2. **Register an Elder**
   - Go to welcome page → Sign Up
   - Select Elder role
   - Create account (generates 8-digit pairing code)

3. **Link Manager & Elder**
   - Manager account can link to multiple elders using the pairing code
   - Once linked, manager sees elder's medication schedule

4. **Test 2FA (Optional)**
   - Manager can enable 2FA in Profile settings
   - Uses Google Authenticator or similar TOTP apps

---

## Troubleshooting

### "Column 'cm_2fa_secret' not found"
→ Run the migration script: `http://localhost/BSIT2A_WarmBee/migrate.php`

### Database won't connect
→ Check:
- MySQL is running
- Database `warmbee_db` exists
- Username: `root`, Password: (empty)
- Host: `127.0.0.1:3306`

### Migration fails
→ Try manual SQL:
```sql
ALTER TABLE tbl_comanager ADD COLUMN cm_2fa_secret varchar(255) DEFAULT NULL;
```

---

## Architecture

```
├── config/
│   └── Database.php         ← Database connection (singleton PDO)
├── app/
│   ├── controllers/         ← Business logic
│   ├── models/              ← Database queries
│   └── views/               ← Frontend templates
├── database/
│   └── warmbee_db.sql       ← Schema (with 2FA columns)
├── public/
│   ├── index.php            ← Main router
│   └── assets/              ← CSS, JS, images
├── migrate.php              ← 🆕 Migration script
└── verify.php               ← 🆕 Verification script
```

---

## Support

If you encounter any issues:
1. Check `verify.php` for database validation
2. Review error messages in browser console (F12)
3. Check PHP error logs
4. Ensure MySQL/MariaDB is running

All set! 🚀 Your WarmBee application should now work perfectly.
