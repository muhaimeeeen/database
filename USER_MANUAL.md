# HDB Analytics Dashboard - User Manual

**INF2003 Database Systems Project**  
**Group 38**  
**Version 1.0**  
**November 2025**

---

## Table of Contents
1. [System Requirements](#system-requirements)
2. [Installation & Setup](#installation--setup)
3. [Database Configuration](#database-configuration)
4. [Running the Application](#running-the-application)
5. [Features Overview](#features-overview)
6. [Administration](#administration)
7. [Troubleshooting](#troubleshooting)
8. [Project Structure](#project-structure)

---

## System Requirements

### Minimum Hardware Requirements
- **RAM**: 4GB minimum, 8GB recommended
- **Storage**: 2GB free space for application and databases
- **Processor**: Dual-core processor or better

### Software Requirements
- **Operating System**: Windows 10/11, macOS 10.15+, or Linux (Ubuntu 18.04+)
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **PHP**: Version 7.4 or higher (PHP 8.0+ recommended)
- **MySQL**: Version 8.0 or higher
- **MongoDB**: Version 5.0 or higher
- **Composer**: PHP dependency manager
- **Web Browser**: Chrome 90+, Firefox 88+, Safari 14+, or Edge 90+

### Required PHP Extensions
- `pdo_mysql` - MySQL database driver
- `mongodb` - MongoDB database driver
- `json` - JSON processing
- `mbstring` - Multibyte string support

---

## Installation & Setup

### Step 1: Download Project Files

1. Download the project zip file from the submission portal
2. Extract the contents to your web server's document root:
   - **Windows**: `C:\xampp\htdocs\INF2003_databasesystems\`
   - **macOS/Linux**: `/var/www/html/INF2003_databasesystems/`

### Step 2: Install PHP Dependencies

Open a terminal/command prompt and navigate to the project directory:

```bash
cd /path/to/INF2003_databasesystems
composer install
```

This will install the MongoDB PHP library and other dependencies.

### Step 3: Configure Web Server

#### Apache Configuration
Ensure your Apache configuration points to the `public/` directory:

```apache
DocumentRoot "C:/xampp/htdocs/INF2003_databasesystems/public"
<Directory "C:/xampp/htdocs/INF2003_databasesystems/public">
    Options Indexes FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```

#### Nginx Configuration
```nginx
server {
    listen 80;
    server_name localhost;
    root /var/www/html/INF2003_databasesystems/public;
    index index.php index.html;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

---

## Database Configuration

### MySQL Database Setup

#### Step 1: Create the Database

1. Open MySQL command line or use phpMyAdmin
2. Run the schema creation script:

```bash
mysql -u root -p < database/schema.sql
```

This will create:
- Database: `hdb_analytics`
- Tables: `town`, `flattype`, `towncodemap`, `towndemographics`, `resaletransaction`, `propertyinfo`
- Views: `resale_details`
- Indexes for performance optimization

#### Step 2: Import CSV Data

Import the provided CSV datasets:

```bash
# Use the import script (if available)
php database/import-csv-data.php

# Or manually import via MySQL:
mysql -u root -p hdb_analytics
```

Then run the SQL import commands for each CSV file in `attached_assets/`.

#### Step 3: Verify Data Import

Check that data was imported correctly:

```sql
USE hdb_analytics;
SELECT COUNT(*) FROM resaletransaction;  -- Should show ~968,000+ records
SELECT COUNT(*) FROM town;               -- Should show 26 towns
SELECT COUNT(*) FROM flattype;           -- Should show 7 flat types
```

### MongoDB Setup

#### Step 1: Start MongoDB Service

**Windows:**
```bash
net start MongoDB
```

**macOS/Linux:**
```bash
sudo systemctl start mongod
```

#### Step 2: Create Collections

The application will automatically create the following collections when first used:
- `messages.reviews` - User reviews for towns
- `messages.contacts` - Contact form submissions
- `hdb.searches` - Search query logs

#### Step 3: Verify MongoDB Connection

Test the connection by running:

```bash
mongosh
use hdb
db.searches.find().limit(5)
```

### Step 4: Configure Database Credentials

Edit the database configuration files:

#### MySQL Configuration (`includes/db-config.php`)
```php
// Update these values with your MySQL credentials
$config = parse_ini_file('/var/www/private/db-config.ini');
// File should contain:
// servername=localhost
// dbname=hdb_analytics
// username=your_mysql_username
// password=your_mysql_password
```

#### MongoDB Configuration (`includes/functions.php`)
```php
// Update MongoDB connection string if needed
function getMongoClient() {
    static $client = null;
    if ($client === null) {
        $client = new Client("mongodb://admin:123@localhost:27017/?authSource=admin");
    }
    return $client;
}
```

---

## Running the Application

### Method 1: Using PHP Built-in Server (Development)

1. Open terminal in project root
2. Run:
```bash
cd public
php -S localhost:8000
```
3. Open browser: `http://localhost:8000`

### Method 2: Using Apache/Nginx (Production)

1. Ensure web server is running
2. Open browser: `http://localhost/INF2003_databasesystems/public/`

### First-Time Setup Checklist

- [ ] MySQL database created and populated
- [ ] MongoDB service running
- [ ] PHP dependencies installed (`composer install`)
- [ ] Database credentials configured
- [ ] Web server properly configured
- [ ] Application loads without errors

---

## Features Overview

### Public Features

#### 1. Homepage (`index.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/`
- **Features**:
  - Quick search bar
  - Featured properties overview
  - Navigation to all major features
  - Statistics dashboard (total transactions, average prices)

#### 2. Property Search (`search.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/search.php`
- **Features**:
  - Search by town, street, or block number
  - Sort by price, floor area, or date
  - Ascending/descending order options
  - Popular searches display
  - Pagination for large result sets

**How to Use**:
1. Enter search term in the search bar
2. Select sort criteria and order
3. Click "Search"
4. Browse results with pagination

#### 3. Advanced Property Filters (`properties.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/properties.php`
- **Features**:
  - Filter by town, flat type, price range
  - Filter by floor area, storey range
  - Filter by lease commence year
  - Sort by multiple criteria

**How to Use**:
1. Select filters from dropdown menus
2. Enter price range if desired
3. Click "Apply Filters"
4. View filtered results

#### 4. Property Detail View (`property-detail.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/property-detail.php?id=123`
- **Features**:
  - Detailed property information
  - Price and specifications
  - Location details
  - Reviews and ratings (if available)

#### 5. Price Trends (`price-trends.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/price-trends.php`
- **Features**:
  - Interactive line charts showing price trends over time
  - Filter by specific town
  - Year-over-year change calculations
  - Visual data representation using Chart.js

**How to Use**:
1. Select a town from dropdown (optional)
2. View price trend chart
3. Analyze year-over-year changes

#### 6. Town Comparison (`compare.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/compare.php`
- **Features**:
  - Compare multiple towns side-by-side
  - Average prices, transaction counts
  - Available flat types per town
  - Visual charts for comparison

**How to Use**:
1. Select multiple towns from the list
2. Click "Compare Towns"
3. View comparison charts and statistics

#### 7. Smart Recommendations (`smart-recommendations.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/smart-recommendations.php`
- **Features**:
  - Personalized recommendations based on budget
  - Filter by flat type and size preferences
  - Price-per-square-meter analysis
  - Horizontal bar charts

**How to Use**:
1. Enter your budget
2. Select preferred flat type
3. Choose size range
4. Click "Get Recommendations"
5. View personalized results

#### 8. Affordability Calculator (`affordability-calculator.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/affordability-calculator.php`
- **Features**:
  - Calculate affordable property price based on income
  - Singapore HDB 30% income rule
  - Mortgage payment calculations
  - Recommendations based on affordability

**How to Use**:
1. Enter monthly household income
2. Enter down payment amount
3. Select loan tenure
4. Click "Calculate Affordability"
5. View recommended price range

#### 9. Submit Review (`submit_review.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/submit_review.php`
- **Features**:
  - Submit reviews for towns
  - Rate towns with 1-5 stars
  - Add tags and comments
  - Reviews stored in MongoDB

**How to Use**:
1. Select town from dropdown
2. Enter your name
3. Add rating (1-5 stars)
4. Write review and add tags
5. Click "Submit Review"

#### 10. Technical Report (`tech-report.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/tech-report.php`
- **Features**:
  - SQL vs NoSQL performance comparison
  - Execution time measurements
  - Query structure comparison
  - Performance analysis charts

### Admin Features

#### Admin Dashboard (`admin/index.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/admin/`
- **Features**:
  - Property management interface
  - View all properties in table format
  - Quick statistics overview
  - Links to add/edit/delete properties

**How to Access**:
1. Navigate to `/admin/` directory
2. (Note: Authentication should be implemented for production)

#### Add Property (`admin/add-property.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/admin/add-property.php`
- **Features**:
  - Form to add new property listings
  - All property details input fields
  - Validation and error handling

#### Edit Property (`admin/edit-property.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/admin/edit-property.php?id=123`
- **Features**:
  - Edit existing property details
  - Pre-filled form with current data
  - Update confirmation

#### Delete Property (`admin/delete-property.php`)
- **URL**: `http://localhost/INF2003_databasesystems/public/admin/delete-property.php?id=123`
- **Features**:
  - Delete properties from database
  - Confirmation dialog
  - Success/error messages

---

## Administration

### Database Maintenance

#### MySQL Backup
```bash
mysqldump -u root -p hdb_analytics > hdb_analytics_backup.sql
```

#### MongoDB Backup
```bash
mongodump --db hdb --out ./mongodb_backup/
```

#### Performance Optimization
- Monitor slow queries in MySQL:
```sql
SHOW PROCESSLIST;
```

- Check MongoDB performance:
```bash
mongostat
```

### Security Best Practices

1. **Change default passwords** for MySQL and MongoDB
2. **Implement authentication** for admin panel
3. **Use HTTPS** in production environment
4. **Regular backups** of both databases
5. **Update dependencies** regularly (`composer update`)
6. **Sanitize all user inputs** (already implemented)
7. **Use prepared statements** (already implemented)

---

## Troubleshooting

### Common Issues

#### Issue 1: "Database connection failed"
**Symptoms**: Red error message on page load

**Solutions**:
1. Check MySQL service is running:
   ```bash
   # Windows
   net start MySQL80
   
   # macOS/Linux
   sudo systemctl start mysql
   ```

2. Verify credentials in `includes/db-config.php`

3. Test connection manually:
   ```bash
   mysql -u your_username -p
   ```

4. Check if database exists:
   ```sql
   SHOW DATABASES;
   ```

#### Issue 2: "MongoDB connection error"
**Symptoms**: Reviews or searches not saving

**Solutions**:
1. Check MongoDB service:
   ```bash
   # Windows
   net start MongoDB
   
   # macOS/Linux
   sudo systemctl start mongod
   ```

2. Verify MongoDB connection string in `includes/functions.php`

3. Test connection:
   ```bash
   mongosh
   ```

#### Issue 3: "Class 'MongoDB\Client' not found"
**Symptoms**: Fatal error on page load

**Solutions**:
1. Install MongoDB PHP extension:
   ```bash
   pecl install mongodb
   ```

2. Add to php.ini:
   ```ini
   extension=mongodb.so
   ```

3. Run composer install:
   ```bash
   composer install
   ```

#### Issue 4: Slow page loading
**Symptoms**: Pages take >5 seconds to load

**Solutions**:
1. Ensure indexes are created:
   ```sql
   USE hdb_analytics;
   SHOW INDEX FROM resaletransaction;
   ```

2. Check if statistics are hardcoded (already implemented for performance)

3. Increase PHP memory limit in php.ini:
   ```ini
   memory_limit = 256M
   ```

#### Issue 5: Search returns no results
**Symptoms**: Empty results despite data being present

**Solutions**:
1. Verify data import:
   ```sql
   SELECT COUNT(*) FROM resaletransaction;
   ```

2. Check search query in URL parameters
3. Clear any active filters
4. Try a broader search term

#### Issue 6: Charts not displaying
**Symptoms**: Blank spaces where charts should appear

**Solutions**:
1. Check browser console for JavaScript errors
2. Verify internet connection (Chart.js loaded from CDN)
3. Ensure data is available for the selected parameters
4. Try refreshing the page (Ctrl+F5)

### Getting Help

If you encounter issues not covered here:

1. Check PHP error logs:
   ```bash
   # Location varies by system
   tail -f /var/log/php_errors.log
   ```

2. Check web server error logs:
   ```bash
   # Apache
   tail -f /var/log/apache2/error.log
   
   # Nginx
   tail -f /var/log/nginx/error.log
   ```

3. Enable PHP error display (development only):
   ```php
   // Add to top of PHP file
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```

---

## Project Structure

```
INF2003_databasesystems/
├── public/                           # Web root directory
│   ├── index.php                    # Homepage
│   ├── search.php                   # Search results
│   ├── properties.php               # Property listings with filters
│   ├── property-detail.php          # Individual property details
│   ├── price-trends.php             # Price trend charts
│   ├── compare.php                  # Town comparison tool
│   ├── smart-recommendations.php    # Personalized recommendations
│   ├── affordability-calculator.php # Mortgage calculator
│   ├── submit_review.php            # Submit town reviews
│   ├── tech-report.php              # Performance analysis
│   ├── about.php                    # About page
│   ├── contact.php                  # Contact form
│   └── admin/                       # Admin panel
│       ├── index.php                # Admin dashboard
│       ├── add-property.php         # Add new property
│       ├── edit-property.php        # Edit property
│       └── delete-property.php      # Delete property
│
├── includes/                        # PHP includes
│   ├── db-config.php                # MySQL configuration
│   ├── functions.php                # Helper functions & MongoDB config
│   ├── header.php                   # Header template
│   └── footer.php                   # Footer template
│
├── data/                            # Data files
│   └── db-functions.php             # Database query functions
│
├── database/                        # Database files
│   ├── schema.sql                   # MySQL schema
│   ├── hdb_full_data.sql            # Full dataset (if provided)
│   ├── import-csv-data.php          # CSV import script
│   └── sample-data.sql              # Sample data
│
├── attached_assets/                 # Raw datasets
│   ├── HDBPropertyInformation_*.csv
│   ├── Resale Flat Prices_*.csv
│   ├── Report 1.pdf                 # Progress report
│   └── Project Brief.pdf            # Project requirements
│
├── assets/                          # Static assets
│   ├── css/
│   │   └── style.css               # Custom styles
│   ├── js/
│   │   └── script.js               # JavaScript functions
│   └── images/                     # Images directory
│
├── vendor/                          # Composer dependencies
├── composer.json                    # PHP dependencies
├── composer.lock                    # Dependency lock file
├── README.md                        # Project overview
└── USER_MANUAL.md                   # This file
```

---

## Support & Contact

For technical support or questions about this application:

- **Project Repository**: [GitHub link if available]
- **Email**: [Group contact email]
- **Course**: INF2003 Database Systems, AY 2025/2026
- **Group**: 38

---

**Version History**
- v1.0 (November 2025): Initial release for final submission

**Last Updated**: November 12, 2025