<?php
/**
 * Helper Functions
 */

require_once __DIR__ . '/../vendor/autoload.php';
use MongoDB\Client;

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

require_once 'db-config.php';

if (!function_exists('getTransactionsByFlatType')) {
    function getTransactionsByFlatType() {
        global $conn;

        $query = "
            SELECT f.flat_type, 
                   COUNT(r.resale_id) AS total_transactions, 
                   AVG(r.resale_price) AS average_price
            FROM resaletransaction r
            JOIN flattype f ON r.flat_type_id = f.flat_type_id
            GROUP BY f.flat_type
            ORDER BY f.flat_type;
        ";

        $result = mysqli_query($conn, $query);

        if (!$result) {
            die('Query Error: ' . mysqli_error($conn));
        }

        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }

        return $data;
    }
}






?>
