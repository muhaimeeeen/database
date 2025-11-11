<?php
// This script deletes a single review based on its unique MongoDB ID.

require_once __DIR__ . '/../vendor/autoload.php';
use MongoDB\Client;
use MongoDB\BSON\ObjectId;

// --- 1. GET THE ID AND TOWN FROM THE URL ---
// We need the ID to know *what* to delete.
// We need the Town to know *where* to redirect back to.
$comment_id = $_GET['id'] ?? null;
$town = $_GET['town'] ?? 'index.php'; // Default redirect to index if town is missing

if (!$comment_id) {
    die("Error: No comment ID provided.");
}

try {
    // --- 2. CONNECT TO MONGODB ---
    $client = new Client("mongodb://admin:123@localhost:27017/?authSource=admin");
    $collection = $client->messages->reviews;

    // --- 3. DELETE THE DOCUMENT ---
    // We find the document by its unique '_id'.
    // We must convert the ID string from the URL into a MongoDB ObjectId.
    $deleteResult = $collection->deleteOne([
        '_id' => new ObjectId($comment_id)
    ]);

    // --- 4. REDIRECT BACK ---
    // After deleting, send the user back to the property page for that town.
    // We add 'deleted=1' to the URL, though we don't use it (it's good for debugging).
    header("Location: property-detail.php?town=" . urlencode($town) . "&deleted=1");
    exit;

} catch (Exception $e) {
    die("Error deleting document: " . $e->getMessage());
}
?>