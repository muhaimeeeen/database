# HDB Analytics - HDB Resale Transaction Platform

## Overview

HDB Analytics is a comprehensive database project built with PHP showcasing HDB (Housing Development Board) resale transaction data across Singapore. The application provides transaction browsing, search functionality, and market insights with a public-facing website and administrative backend. This serves as a full-featured demonstration project for the INF2003 Database course, designed to demonstrate both relational (MySQL) and non-relational database implementations.

**Status**: Complete HDB Analytics platform with working CRUD functionality. Session-based demo mode active. Ready for manual MySQL database connection.

## Recent Changes

**November 7, 2025** - Complete HDB Analytics conversion with working CRUD:
- Replaced generic property schema with HDB-specific analytics schema (resale transactions, town demographics, flat types)
- Updated all frontend pages to display HDB resale transactions instead of generic properties
- Redesigned homepage with HDB analytics dashboard showing transaction statistics
- Implemented advanced filtering for HDB data (town, flat type, price, rooms)
- Updated mock data service with realistic HDB transaction data
- **Implemented full CRUD functionality**: Add, edit, and delete HDB transactions with session-based persistence
- Admin pages fully functional with user feedback messages
- Created comprehensive MySQL schema matching provided HDB analytics SQL files
- Rebranded from "Property Hub" to "HDB Analytics" across all pages

## User Preferences

Preferred communication style: Simple, everyday language.

## System Architecture

### Frontend Architecture

**Technology Stack**: PHP 8.2, HTML5, CSS3, and JavaScript with Bootstrap 5 for responsive UI.

**Design Pattern**: Multi-page application (MPA) with server-side rendering and progressive enhancement.

**Responsive Design**: Mobile-first Bootstrap grid system supporting desktop, tablet, and mobile viewports.

**Asset Organization**: Static assets organized under `/public/assets/` with CSS, JavaScript directories.

### Backend Architecture

**Server Technology**: PHP 8.2 on built-in development server (port 5000).

**Application Structure**:
- `/public/` - Web root with public-facing pages
- `/public/admin/` - Administrative functionality
- `/includes/` - Shared PHP components (header, footer, config, functions)
- `/data/` - Mock data service (temporary, to be replaced by MySQL)
- `/database/` - SQL schema and full HDB data files

**Page Organization**:
- **Public Pages**: Homepage (analytics dashboard), resale transaction listings, transaction details, search results, contact form, about page
- **Admin Pages**: Dashboard, CRUD operations for HDB data management

### Data Layer

**Current State**: Using HDB-specific mock data service (`data/mock-data.php`) with session-based persistence for CRUD operations. Changes persist during user session for demo purposes.

**Primary Database (To Be Connected)**: MySQL relational database for HDB analytics data storage.

**Database Schema Design**: Comprehensive HDB schema in `database/schema.sql` featuring:
- **town** - Master table for Singapore towns/neighborhoods
- **flattype** - HDB flat type classifications (1 ROOM, 2 ROOM, 3 ROOM, 4 ROOM, 5 ROOM, EXECUTIVE, MULTI-GENERATION)
- **towncodemap** - Maps abbreviated town codes to full names  
- **towndemographics** - Demographic information by town and year (population data)
- **resaletransaction** - Main HDB resale transaction records (block, street, price, flat details, lease information)
- **propertyinfo** - HDB property building information (dwelling units, facilities, year completed)

**Relationships**:
- 1-to-Many: Town → Resale Transactions
- 1-to-Many: Flat Type → Resale Transactions
- 1-to-Many: Town → Town Demographics
- 1-to-Many: Town → Property Info
- View: resale_details (joins transactions with town and flat type data)

**Full Dataset Available**: Complete HDB analytics data from attached SQL files consolidated in `database/hdb_full_data.sql`.

**CRUD Operations**: Fully functional in demo mode with session-based persistence:
- `addTransaction()` - Creates new HDB transactions with auto-incrementing IDs
- `updateTransaction()` - Updates existing transactions with validation
- `deleteTransaction()` - Removes transactions from session storage
- All changes persist during user session and are ready for MySQL migration

**Dual Database Strategy**: Project designed to demonstrate both relational (MySQL) and non-relational database implementations for INF2003 requirements.

### Key Features Architecture

**HDB Analytics Dashboard**: Homepage displays:
- Total transaction count
- Average resale price
- Lowest and highest prices
- Recent transactions grid
- Statistics by town and flat type

**Search and Filtering**: Advanced HDB-specific search:
- Town-based filtering
- Flat type selection (1-7 rooms)
- Price range filtering (min/max)
- Sort by price, floor area, or date
- Text search (town, street, block number)

**Transaction Display**: Multi-level presentation:
- Dashboard with 6 recent transactions
- Grid-based listing with advanced filters
- Detailed transaction pages with complete HDB data
- Responsive card-based design

**Transaction Details Page**: Comprehensive information including:
- Flat type, model, and room count
- Floor area in square meters
- Storey range
- Lease commencement year and remaining lease
- Resale price and price per sqm
- Transaction month
- Town and street location

**Form Handling**: Server-side processing for:
- General inquiries
- Admin CRUD operations (ready for MySQL integration)

### Security Considerations

**Current Implementation**:
- Input sanitization via sanitizeInput() function
- XSS prevention through htmlspecialchars on all output
- Form validation on both client and server side

**Ready for MySQL**:
- Database configuration structured for PDO with prepared statements
- Comments showing proper PDO implementation patterns
- SQL injection prevention architecture

**To Be Implemented**:
- Admin authentication system
- CSRF token protection
- Session management

## External Dependencies

### Frontend Libraries
- **Bootstrap 5**: Responsive CSS framework (via CDN)
- **Font Awesome 6**: Icon library (via CDN)

### Backend Dependencies
- **PHP 8.2**: Core runtime (installed via Replit module)
- **MySQL**: Relational database (to be connected manually)
- **PHP Built-in Server**: Development server on port 5000

### Asset Dependencies
- **System fonts**: 'Segoe UI', Tahoma, Geneva, Verdana with fallback stack
- **CSS Custom Properties**: Bootstrap theming variables

## Database Integration Guide

### Current Setup (Mock Data)

The website currently uses `data/mock-data.php` providing:
- Sample HDB towns (19 Singapore neighborhoods)
- Flat types (1 ROOM through MULTI-GENERATION)
- 10 sample resale transactions with realistic data
- Town demographics samples
- Helper functions: getAllTransactions(), getTransactionById(), getFeaturedTransactions(), searchTransactions(), getTransactionStats()

### Manual MySQL Connection Steps

1. **Run SQL Scripts**:
   ```bash
   mysql -u username -p < database/schema.sql
   mysql -u username -p hdb_analytics < database/hdb_full_data.sql
   ```

2. **Update Configuration** (`includes/db-config.php`):
   - Set database credentials (host, name="hdb_analytics", user, password)
   - Uncomment PDO connection block
   - Remove mock data include

3. **Implement Database Functions**:
   Replace mock functions in `data/mock-data.php` with PDO queries:
   ```php
   function getAllTransactions() {
       global $pdo;
       $stmt = $pdo->query("SELECT * FROM resale_details ORDER BY month DESC");
       return $stmt->fetchAll();
   }
   ```

4. **Implement CRUD Operations**:
   - Add transaction: INSERT into resaletransaction
   - Update transaction: UPDATE with proper validation
   - Delete transaction: DELETE with proper handling
   - Aggregate queries for statistics

## Project Structure

```
hdb-analytics/
├── public/                     # Web root (served by PHP server)
│   ├── index.php              # Analytics dashboard with stats
│   ├── properties.php         # Resale transaction listings
│   ├── property-detail.php    # Individual transaction details
│   ├── search.php             # Search results
│   ├── contact.php            # Contact form
│   ├── about.php              # About page
│   ├── admin/                 # Admin area
│   │   ├── index.php         # Admin dashboard
│   │   ├── add-property.php  # Add transaction form
│   │   ├── edit-property.php # Edit transaction form
│   │   └── delete-property.php # Delete handler
│   └── assets/                # Static files
│       ├── css/style.css      # Custom styles
│       └── js/script.js       # JavaScript enhancements
├── includes/                  # PHP includes
│   ├── header.php            # Site header (HDB Analytics branding)
│   ├── footer.php            # Site footer
│   ├── db-config.php         # Database configuration
│   └── functions.php         # Helper functions
├── data/                      # Data layer
│   └── mock-data.php         # HDB mock data service (temporary)
├── database/                  # Database files
│   ├── schema.sql            # HDB Analytics MySQL schema
│   └── hdb_full_data.sql     # Complete HDB dataset
└── README.md                 # Documentation
```

## Workflow Configuration

**php-server**: Runs PHP built-in development server on port 5000, serving from `/public` directory.
- Command: `php -S 0.0.0.0:5000 -t public`
- Output: webview (accessible via Replit webview panel)
- Status: Running

## Future Enhancements

### Phase 1: Database Connection
- Implement PDO-based data access layer for HDB schema
- Connect to MySQL database
- Implement full CRUD with prepared statements for transactions
- Add data import tools for HDB datasets

### Phase 2: Advanced Analytics
- Price trend charts by town and flat type
- Comparative analysis tools
- Heat maps for pricing by location
- Lease remaining analysis
- Price per sqm analytics

### Phase 3: Authentication & Security
- Admin authentication system
- Session management
- CSRF protection
- User roles and permissions

### Phase 4: NoSQL Integration (INF2003 Requirement)
- MongoDB for analytics aggregations
- Redis for caching frequently accessed statistics
- Search engine integration (Elasticsearch) for advanced queries
- Real-time price tracking and alerts

## INF2003 Database Project Notes

- **Dataset**: Based on actual Singapore HDB resale transaction data
- **Schema**: Normalized relational database design with proper foreign keys
- **Demonstrates**: Complex queries, joins, views, aggregations
- **Dual Database**: Ready for both MySQL (relational) and NoSQL implementations
- **Real-world Application**: Practical use case for property market analysis

## Technical Notes

- All pages use consistent header/footer includes
- Mock data functions use same signatures as future MySQL implementations
- Database schema includes indexes for query performance optimization
- Foreign key constraints ensure referential integrity
- Bootstrap 5 provides mobile-responsive design
- All external resources (Bootstrap, Font Awesome) loaded via CDN
- Transaction data includes realistic HDB-specific fields (lease, storey range, flat model)
