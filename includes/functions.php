<?php
/**
 * Helper Functions
 *
 * This file includes a mix of utility functions and data-access functions.
 */

require_once __DIR__ . '/../vendor/autoload.php';
use MongoDB\Client;

/**
 * Gets a shared MongoDB client instance (Singleton pattern).
 * @return Client
 */
function getMongoClient() {
    static $client = null;
    if ($client === null) {
        $client = new Client("mongodb://admin:123@localhost:27017/?authSource=admin");
    }
    return $client;
}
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
        // Use the shared client
        $client = getMongoClient();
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
        // Use the shared client
        $client = getMongoClient();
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
        // Use the shared client
        $client = getMongoClient();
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
            'total_transactions' => 0,
            'avg_price' => 0,
            'min_price' => 0,
            'max_price' => 0,
            'avg_psm' => 0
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
                COUNT(*) as total_transactions,
                AVG(resale_price) as avg_price,
                MIN(resale_price) as min_price,
                MAX(resale_price) as max_price,
                AVG(resale_price / floor_area_sqm) as avg_psm
            FROM resaletransaction 
            WHERE town_id = ?
        ");
        $stmt_stats->execute([$town_id]);
        $stats = $stmt_stats->fetch();
        if ($stats) {
            $data['stats']['total_transactions'] = $stats['total_transactions'];
            $data['stats']['avg_price'] = $stats['avg_price'];
            $data['stats']['min_price'] = $stats['min_price'];
            $data['stats']['max_price'] = $stats['max_price'];
            $data['stats']['avg_psm'] = $stats['avg_psm'];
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

/**
 * Logs a user's search query and filters into MongoDB.
 */
function logSearchQuery($filters) {
    // Sanitize the search term and ensure it's not just whitespace.
    $searchTerm = isset($filters['search']) ? trim($filters['search']) : null;

    // Only log if the search term is not empty after trimming.
    if (empty($searchTerm)) {
        return false;
    }

    $mongoSuccess = false;
    $mysqlSuccess = false;

    // --- Log to MongoDB (NoSQL) ---
    try {
        $client = getMongoClient();
        $collection = $client->hdb->searches;

        $search_log = [
            'search_term' => $searchTerm,
            'filters' => $filters,
            'timestamp' => new MongoDB\BSON\UTCDateTime(),
        ];

        $collection->insertOne($search_log);
        $mongoSuccess = true;
    } catch (Exception $e) {
        error_log("MongoDB Error (logSearchQuery): " . $e->getMessage());
    }

    // --- Log to MySQL (SQL) ---
    try {
        global $pdo;
        if (isset($pdo)) {
            $sql = "INSERT INTO search_logs (search_term) VALUES (?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$searchTerm]);
            $mysqlSuccess = true;
        }
    } catch (PDOException $e) {
        error_log("MySQL Error (logSearchQuery): " . $e->getMessage());
    }

    return $mongoSuccess || $mysqlSuccess; // Return true if at least one log succeeded
}

/**
 * Fetches the most popular search terms from MongoDB.
 */
function getPopularSearches($limit = 5) {
    try {
        $client = getMongoClient();
        $collection = $client->hdb->searches;

        $pipeline = [
            // Stage 1: Filter out documents where search_term is null or an empty string
            ['$match' => ['search_term' => ['$ne' => null, '$ne' => '']]],
            // Stage 2: Group by search term and count occurrences
            ['$group' => [
                '_id' => ['$trim' => ['input' => '$search_term']], // Trim whitespace before grouping
                'count' => ['$sum' => 1]
            ]],
            // Stage 3: Sort by count in descending order
            ['$sort' => ['count' => -1]],
            // Stage 4: Limit the number of results
            ['$limit' => $limit]
        ];

        $cursor = $collection->aggregate($pipeline);
        return $cursor->toArray();

    } catch (Exception $e) {
        error_log("MongoDB Error (getPopularSearches): " . $e->getMessage());
        return [];
    }
}

/**
 * Fetches the most popular search terms from MySQL.
 * This is the SQL equivalent of the MongoDB aggregation.
 */
function getPopularSearchesMySQL($limit = 5) {
    global $pdo;
    try {
        $limit = (int)$limit;
        $sql = "
            SELECT 
                search_term AS _id, 
                COUNT(search_term) AS count
            FROM search_logs
            WHERE search_term IS NOT NULL AND search_term != ''
            GROUP BY search_term
            ORDER BY count DESC
            LIMIT ?
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("MySQL Error (getPopularSearchesMySQL): " . $e->getMessage());
        return [];
    }
}
function updateReview($review_id, $updated_data) {
    try {
        $client = getMongoClient();
        $collection = $client->messages->reviews;
        
        $updateResult = $collection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($review_id)],
            ['$set' => $updated_data]
        );
        
        return $updateResult->getModifiedCount() === 1;
    } catch (Exception $e) {
        error_log("MongoDB Error: " . $e->getMessage());
        return false;
    }
}
?>
