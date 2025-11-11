<?php
/**
 * Helper Functions
 */

require_once __DIR__ . '/../vendor/autoload.php';
use MongoDB\Client;


// NOTE: db-config.php is no longer required here.
// The page itself (e.g., compare.php, properties.php) will include it.

function formatPrice($price) {
    return '$' . number_format($price, 0);
}

function formatNumber($number) {
    return number_format($number);
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function isActive($page) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page == $page) ? 'active' : '';
}

function truncateText($text, $length = 150) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

function getPropertyStatusBadge($status) {
    $badges = [
        'available' => '<span class="badge bg-success">Available</span>',
        'sold' => '<span class="badge bg-danger">Sold</span>',
        'rented' => '<span class="badge bg-warning">Rented</span>',
        'pending' => '<span class="badge bg-info">Pending</span>',
    ];
    return $badges[$status] ?? '';
}

function saveInquiry($inquiry_data) {
    try {
        // Connect to MongoDB
        $client = new Client("mongodb://admin:123@localhost:27017/?authSource=admin");

        $collection = $client->messages->contacts;

        // Add timestamp
        $inquiry_data['created_at'] = new MongoDB\BSON\UTCDateTime();

        // Insert document
        $result = $collection->insertOne($inquiry_data);

        return $result->getInsertedCount() === 1;
    } catch (Exception $e) {
        error_log("MongoDB Error: " . $e->getMessage());
        return false;
    }
}

function saveReview($review_data) {
    try {
        // Connect to MongoDB (same credentials as saveInquiry)
        $client = new Client("mongodb://admin:123@localhost:27017/?authSource=admin");

        // Select the database 'messages' and a *new* collection 'reviews'
        $collection = $client->messages->reviews;

        // Add timestamp
        $review_data['created_at'] = new MongoDB\BSON\UTCDateTime();

        // Insert the review document
        $result = $collection->insertOne($review_data);

        return $result->getInsertedCount() === 1;
    } catch (Exception $e) {
        // Log the error
        error_log("MongoDB Error (saveReview): " . $e->getMessage());
        return false;
    }
}

/**
 * Fetches all reviews for a specific town from MongoDB
 */
function getReviewsByTown($town_name) {
    try {
        // Connect to MongoDB
        $client = new Client("mongodb://admin:123@localhost:27017/?authSource=admin");
        
        // Select the reviews collection
        $collection = $client->messages->reviews;

        // Find all reviews matching the town name
        // Sort by 'created_at' in descending order (newest first)
        $cursor = $collection->find(
            ['town' => $town_name], // Filter: find where 'town' matches
            ['sort' => ['created_at' => -1]] // Options: sort by creation date
        );

        return $cursor->toArray(); // Return all found reviews as an array
    
    } catch (Exception $e) {
        error_log("MongoDB Error (getReviews): " . $e->getMessage());
        return []; // Return an empty array on failure
    }
}


// --- NEW FUNCTION FOR COMPARE.PHP ---

/**
 * Fetches all comparison data for a single town.
 * This function is new and is needed by compare.php
 */
function getTownComparisonData($town_id) {
    global $pdo; // From db-config.php
    
    $data = [
        'town_name' => '',
        'stats' => [
            'avg_price' => 0,
            'min_price' => 0,
            'max_price' => 0
        ],
        'flat_types' => []
    ];

    try {
        // 1. Get Town Name
        $stmt_town = $pdo->prepare("SELECT town_name FROM town WHERE town_id = ?");
        $stmt_town->execute([$town_id]);
        $town = $stmt_town->fetch();
        if ($town) {
            $data['town_name'] = $town['town_name'];
        }

        // 2. Get Price Stats (Avg, Min, Max)
        $stmt_stats = $pdo->prepare("
            SELECT 
                AVG(resale_price) as avg_price,
                MIN(resale_price) as min_price,
                MAX(resale_price) as max_price
            FROM resaletransaction 
            WHERE town_id = ?
        ");
        $stmt_stats->execute([$town_id]);
        $stats = $stmt_stats->fetch();
        if ($stats) {
            $data['stats']['avg_price'] = $stats['avg_price'];
            $data['stats']['min_price'] = $stats['min_price'];
            $data['stats']['max_price'] = $stats['max_price'];
        }

        // 3. Get distinct flat types available in that town
        $stmt_flats = $pdo->prepare("
            SELECT DISTINCT f.flat_type 
            FROM resaletransaction r
            JOIN flattype f ON r.flat_type_id = f.flat_type_id
            WHERE r.town_id = ?
            ORDER BY f.flat_type ASC
        ");
        $stmt_flats->execute([$town_id]);
        
        // Fetches just the flat_type column into a simple array
        $data['flat_types'] = $stmt_flats->fetchAll(PDO::FETCH_COLUMN, 0); 

        return $data;

    } catch (PDOException $e) {
        error_log("getTownComparisonData Error: " . $e->getMessage());
        return null; // Return null on error so the 'if' check in compare.php fails gracefully
    }
}


// --- FIXED ORIGINAL FUNCTION ---


if (!function_exists('getTransactionsByFlatType')) {
    /**
     * This was your original function.
     * I updated it to use the $pdo variable from db-config.php instead of $conn.
     */
    function getTransactionsByFlatType() {
        global $pdo; // Use PDO connection

        $query = "
            SELECT f.flat_type, 
                   COUNT(r.resale_id) AS total_transactions, 
                   AVG(r.resale_price) AS average_price
            FROM resaletransaction r
            JOIN flattype f ON r.flat_type_id = f.flat_type_id
            GROUP BY f.flat_type
            ORDER BY f.flat_type;
        ";

        try {
            $stmt = $pdo->query($query);
            return $stmt->fetchAll(); // Fetch all results
        } catch (PDOException $e) {
            error_log("getTransactionsByFlatType Error: " . $e->getMessage());
            return []; // Return empty array on failure
        }
    }
}
?>
