# Property Hub - Real Estate Website

A comprehensive property listing and management website built with PHP, designed for the INF2003 Database Project.

## Project Overview

Property Hub is a full-featured real estate platform that demonstrates both relational (MySQL) and non-relational database implementations. The website includes property browsing, searching, detailed views, contact forms, and a complete admin dashboard for property management.

## Features

### Public Features
- **Homepage** with featured properties and search functionality
- **Property Listing Page** with advanced filtering (price range, location, type, bedrooms)
- **Property Detail Page** with image gallery, specifications, and inquiry form
- **Search Results Page** with sorting options (price, date)
- **Contact Page** for general inquiries
- **About Us Page** with company information
- **Responsive Design** - works on desktop, tablet, and mobile devices

### Admin Features
- **Admin Dashboard** with property statistics and overview
- **Add Property** - comprehensive form for adding new properties
- **Edit Property** - update existing property information
- **Delete Property** - remove properties from the system
- **Property Management** - complete CRUD operations

## Technology Stack

- **Frontend**: PHP, HTML5, CSS3, JavaScript
- **CSS Framework**: Bootstrap 5
- **Icons**: Font Awesome 6
- **Database**: MySQL (ready for connection)
- **Server**: PHP Built-in Server

## Project Structure

```
├── public/                 # Web root directory
│   ├── index.php          # Homepage
│   ├── properties.php     # Property listing page
│   ├── property-detail.php # Property detail page
│   ├── search.php         # Search results page
│   ├── contact.php        # Contact form page
│   ├── about.php          # About us page
│   └── admin/             # Admin area
│       ├── index.php      # Admin dashboard
│       ├── add-property.php   # Add new property
│       ├── edit-property.php  # Edit property
│       └── delete-property.php # Delete property
├── includes/              # PHP includes
│   ├── header.php         # Header template
│   ├── footer.php         # Footer template
│   ├── db-config.php      # Database configuration
│   └── functions.php      # Helper functions
├── assets/                # Static assets
│   ├── css/
│   │   └── style.css      # Custom styles
│   ├── js/
│   │   └── script.js      # Custom JavaScript
│   └── images/            # Image uploads directory
├── data/                  # Data files
│   └── mock-data.php      # Mock data (temporary)
└── database/              # Database files
    ├── schema.sql         # MySQL database schema
    └── sample-data.sql    # Sample data for testing
```

## Installation & Setup

### Method 1: Using Mock Data (Current Setup)

The website is currently running with mock data and requires no database setup. Simply access the website and explore all features.

**URL**: Check the webview panel on the right

### Method 2: Connect to MySQL Database

Follow these steps to connect to a real MySQL database:

#### Step 1: Create the Database

1. Access your MySQL server
2. Run the SQL schema file:
   ```bash
   mysql -u your_username -p < database/schema.sql
   ```
3. (Optional) Load sample data:
   ```bash
   mysql -u your_username -p property_db < database/sample-data.sql
   ```

#### Step 2: Configure Database Connection

1. Open `includes/db-config.php`
2. Update the database credentials:
   ```php
   define('DB_HOST', 'localhost');        // Your MySQL host
   define('DB_NAME', 'property_db');      // Database name
   define('DB_USER', 'your_username');    // Your MySQL username
   define('DB_PASS', 'your_password');    // Your MySQL password
   ```

#### Step 3: Enable Database Connection

1. In `includes/db-config.php`, uncomment the PDO connection block (lines 15-27)
2. Comment out or remove the mock data include line (line 31)

#### Step 4: Implement Database Functions

Replace the mock functions in `data/mock-data.php` with real MySQL queries using PDO prepared statements. Examples:

```php
function getAllProperties() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM property_full_details ORDER BY listing_date DESC");
    return $stmt->fetchAll();
}

function getPropertyById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM property_full_details WHERE property_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
```

## Database Schema

The database includes the following main tables:

### Core Tables
- **property_types** - Property type classifications (House, Apartment, etc.)
- **properties** - Main property information
- **property_images** - Property photos
- **amenities** - Available amenities
- **property_amenities** - Many-to-many relationship table
- **inquiries** - Customer inquiries
- **agents** - Real estate agents (for future use)

### Key Relationships
- **1-to-Many**: Property Types → Properties
- **1-to-Many**: Properties → Property Images
- **Many-to-Many**: Properties ↔ Amenities (via property_amenities)
- **1-to-Many**: Properties → Inquiries

### Views
- **property_full_details** - Comprehensive property information with joins

## Features for Database Project

This implementation demonstrates:

### Relational Database (MySQL)
- ✅ Normalized database schema (3NF)
- ✅ Multiple relationship types (1-to-many, many-to-many)
- ✅ Foreign key constraints
- ✅ Indexes for performance
- ✅ Database views for complex queries
- ✅ CRUD operations (Create, Read, Update, Delete)
- ✅ Advanced queries with JOINs, aggregates, and filtering
- ✅ Prepared statements for security (SQL injection prevention)

### Advanced SQL Features
- Complex SELECT queries with multiple JOINs
- Aggregate functions (COUNT, SUM, AVG)
- GROUP BY and HAVING clauses
- Subqueries and nested queries
- Views for data abstraction
- Indexes for query optimization
- Transaction support (for future enhancement)

### NoSQL Integration (To Be Implemented)
The following can be added for NoSQL demonstration:
- Property view analytics (document-based)
- User search history (key-value)
- Property reviews and ratings (document-based)
- Real-time property availability (in-memory)

## Usage

### Browsing Properties
1. Visit the homepage
2. Use the search bar to find properties by keyword
3. Browse featured properties or click "View All Properties"
4. Apply filters on the properties page (type, price, bedrooms, city)
5. Click "View Details" to see full property information

### Submitting an Inquiry
1. Navigate to any property detail page
2. Fill out the inquiry form on the right sidebar
3. Submit your message
4. View confirmation on the contact page

### Admin Area
1. Access `/admin/` from the navigation menu
2. View dashboard statistics
3. Browse all properties in the table
4. Add new properties using the "Add New Property" button
5. Edit or delete existing properties

## Security Features

- Input sanitization for all user inputs
- PDO prepared statements (when connected to MySQL)
- CSRF protection ready (to be implemented)
- Password hashing for admin authentication (to be implemented)
- SQL injection prevention
- XSS protection via htmlspecialchars()

## Performance Optimizations

- Database indexes on frequently queried columns
- Image lazy loading
- CSS/JS minification ready
- Database views for complex queries
- Responsive images for different screen sizes

## Future Enhancements

1. **User Authentication**
   - User registration and login
   - Saved property favorites
   - User dashboard

2. **Advanced Search**
   - Map-based search
   - Nearby amenities filter
   - Price alerts

3. **Property Comparison**
   - Side-by-side property comparison
   - Comparison charts

4. **NoSQL Integration**
   - MongoDB for property analytics
   - Redis for caching
   - Search engine integration (Elasticsearch)

5. **Additional Features**
   - Property image upload functionality
   - Email notifications
   - Virtual tours
   - Mortgage calculator
   - Agent management system

## Development Notes

- Mock data is stored in `data/mock-data.php` for demonstration
- All images are loaded from Unsplash for demonstration purposes
- Replace placeholder images with actual property photos in production
- The admin area currently has no authentication (add for production)

## Contact

For questions about this project:
- Email: info@propertyhub.com
- Project: INF2003 Database Group 38

## License

This project is developed for educational purposes as part of the INF2003 Database Module.

---

**Built with ❤️ for INF2003 Database Project**
