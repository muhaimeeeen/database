<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../vendor/autoload.php';
use MongoDB\BSON\ObjectId;

// Get review ID, town, and transaction ID from URL
$review_id = $_GET['id'] ?? null;
$town = $_GET['town'] ?? 'index.php';
$transaction_id = $_GET['transaction_id'] ?? null;

if (!$review_id) {
    die("Error: No review ID provided.");
}

// Fetch existing review data
try {
    $client = getMongoClient();
    $collection = $client->messages->reviews;
    
    $review = $collection->findOne([
        '_id' => new ObjectId($review_id)
    ]);
    
    if (!$review) {
        die("Error: Review not found.");
    }
    
    // Debug: Let's see what data we have
    // error_log("Review data: " . print_r($review, true));
} catch (Exception $e) {
    die("Error fetching review: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updated_data = [
        'user_name' => htmlspecialchars($_POST['user_name']),
        'review_text' => htmlspecialchars($_POST['review_text']),
        'rating' => intval($_POST['rating']),
        'tags' => array_filter(array_map('trim', explode(',', $_POST['tags']))),
    ];

    if (updateReview($review_id, $updated_data)) {
        if ($transaction_id) {
            header("Location: property-detail.php?id=" . urlencode($transaction_id) . "&town=" . urlencode($town) . "&updated=1");
        } else {
            header("Location: property-detail.php?town=" . urlencode($town) . "&updated=1");
        }
        exit;
    } else {
        if ($transaction_id) {
            header("Location: property-detail.php?id=" . urlencode($transaction_id) . "&town=" . urlencode($town) . "&updated=0");
        } else {
            header("Location: property-detail.php?town=" . urlencode($town) . "&updated=0");
        }
        exit;
    }
}

$page_title = 'Edit Review';
include '../includes/header.php';
?>

<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="property-detail.php?town=<?php echo urlencode($town); ?>">Property Details</a></li>
            <li class="breadcrumb-item active">Edit Review</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-edit"></i> Edit Your Review</h4>
                </div>
                <div class="card-body">
                    <form action="edit-review.php?id=<?php echo htmlspecialchars($review_id); ?>&town=<?php echo urlencode($town); ?>&transaction_id=<?php echo htmlspecialchars($transaction_id); ?>" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="user_name" class="form-label">Your Name</label>
                                <input type="text" class="form-control" id="user_name" name="user_name" 
                                       value="<?php echo htmlspecialchars($review['user_name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="rating" class="form-label">Rating (1-5)</label>
                                <select class="form-select" id="rating" name="rating" required>
                                    <option value="5" <?php echo ($review['rating'] == 5) ? 'selected' : ''; ?>>★★★★★ (Excellent)</option>
                                    <option value="4" <?php echo ($review['rating'] == 4) ? 'selected' : ''; ?>>★★★★☆ (Good)</option>
                                    <option value="3" <?php echo ($review['rating'] == 3) ? 'selected' : ''; ?>>★★★☆☆ (Average)</option>
                                    <option value="2" <?php echo ($review['rating'] == 2) ? 'selected' : ''; ?>>★★☆☆☆ (Poor)</option>
                                    <option value="1" <?php echo ($review['rating'] == 1) ? 'selected' : ''; ?>>★☆☆☆☆ (Terrible)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="review_text" class="form-label">Your Review</label>
                            <textarea class="form-control" id="review_text" name="review_text" rows="4" required><?php echo htmlspecialchars($review['review_text']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tags" class="form-label">Tags</label>
                            <input type="text" class="form-control" id="tags" name="tags"
                                   value="<?php
                                   // Debug: Let's see what we have
                                   $tags_value = '';
                                   if (isset($review['tags'])) {
                                       if (is_array($review['tags'])) {
                                           $tags_value = implode(', ', $review['tags']);
                                       } elseif (is_string($review['tags'])) {
                                           $tags_value = $review['tags'];
                                       }
                                   }
                                   echo htmlspecialchars($tags_value);
                                   ?>">
                            <small class="form-text text-muted">Separate tags with a comma (,)</small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Review
                            </button>
                            <a href="property-detail.php?<?php echo $transaction_id ? 'id=' . urlencode($transaction_id) . '&' : ''; ?>town=<?php echo urlencode($town); ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>