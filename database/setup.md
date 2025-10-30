# Database Setup Instructions

## Quick Setup for MAMP/XAMPP

### Method 1: phpMyAdmin (Recommended)
1. Open phpMyAdmin in your browser:
   - **MAMP**: http://localhost:8888/phpMyAdmin
   - **XAMPP**: http://localhost/phpMyAdmin

2. **Important**: If `bookvibe` database already exists, delete it first:
   - Click on `bookvibe` database (if it exists)
   - Click "Operations" tab
   - Click "Drop the database" and confirm

3. Click "Import" tab
4. Choose file: `database/bookvibe.sql`
5. Click "Go" to import

### Method 2: Command Line (Advanced)
```bash
# For MAMP
/Applications/MAMP/Library/bin/mysql -u root -p -P 8889 < database/bookvibe.sql

# For XAMPP
mysql -u root -p < database/bookvibe.sql
```

### What Gets Created
- **Database**: `bookvibe`
- **Tables**: users, books, genres, reviews, favorites, sessions
- **Sample Data**: 50+ books, sample users, reviews
- **Views**: book_ratings, user_stats
- **Triggers**: Automatic rating updates

### Test Connection
After import, visit: `frontend/index.php`
Should display homepage with random books.

### Default Login (for testing)
- **Email**: demo@bookvibe.com
- **Password**: password