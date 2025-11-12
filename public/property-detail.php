<?php
require_once '../includes/db-config.php';
require_once '../includes/functions.php';

$transaction_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$transaction = getTransactionById($transaction_id);

if (!$transaction) {
    header('Location: properties.php');
    exit;
}

$page_title = 'Block ' . $transaction['block'] . ' ' . $transaction['street_name'];
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="properties.php">Resale Transactions</a></li>
            <li class="breadcrumb-item active">Block <?php echo htmlspecialchars($transaction['block']); ?></li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($transaction['flat_type']); ?></span>
                            <span class="badge bg-success mb-2"><?php echo htmlspecialchars($transaction['town_name']); ?></span>
                            <h2>Block <?php echo htmlspecialchars($transaction['block']); ?></h2>
                            <p class="text-muted mb-0">
                                <i class="fas fa-map-marker-alt"></i> 
                                <?php echo htmlspecialchars($transaction['street_name'] . ', ' . $transaction['town_name']); ?>
                            </p>
                        </div>
                        <div class="text-end">
                            <h3 class="text-primary mb-0"><?php echo formatPrice($transaction['resale_price']); ?></h3>
                            <small class="text-muted">Resale Price</small>
                        </div>
                    </div>

                    <hr>

                    <div class="row text-center mb-4">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <i class="fas fa-bed fa-2x text-primary mb-2"></i>
                                <h5><?php echo isset($transaction['num_rooms']) ? htmlspecialchars($transaction['num_rooms']) : 'N/A'; ?></h5>
                                <small class="text-muted">Rooms</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <i class="fas fa-ruler-combined fa-2x text-primary mb-2"></i>
                                <h5><?php echo formatNumber($transaction['floor_area_sqm']); ?></h5>
                                <small class="text-muted">Floor Area (sqm)</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <i class="fas fa-building fa-2x text-primary mb-2"></i>
                                <h5><?php echo htmlspecialchars($transaction['storey_range']); ?></h5>
                                <small class="text-muted">Storey Range</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <i class="fas fa-calendar fa-2x text-primary mb-2"></i>
                                <h5><?php echo $transaction['lease_commence_year']; ?></h5>
                                <small class="text-muted">Lease Start</small>
                            </div>
                        </div>
                    </div>

                    <h4>Transaction Details</h4>
                    <table class="table table-striped">
                        <tbody>
                            <tr>
                                <th width="40%">Flat Type</th>
                                <td><?php echo htmlspecialchars($transaction['flat_type']); ?></td>
                            </tr>
                            <tr>
                                <th>Flat Model</th>
                                <td><?php echo htmlspecialchars($transaction['flat_model']); ?></td>
                            </tr>
                            <tr>
                                <th>Town</th>
                                <td><?php echo htmlspecialchars($transaction['town_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Street Name</th>
                                <td><?php echo htmlspecialchars($transaction['street_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Block</th>
                                <td><?php echo htmlspecialchars($transaction['block']); ?></td>
                            </tr>
                            <tr>
                                <th>Storey Range</th>
                                <td><?php echo htmlspecialchars($transaction['storey_range']); ?></td>
                            </tr>
                            <tr>
                                <th>Floor Area</th>
                                <td><?php echo formatNumber($transaction['floor_area_sqm']); ?> sqm</td>
                            </tr>
                            <tr>
                                <th>Lease Commenced</th>
                                <td><?php echo $transaction['lease_commence_year']; ?></td>
                            </tr>
                            <tr>
                                <th>Remaining Lease</th>
                                <td><?php echo htmlspecialchars($transaction['remaining_lease']); ?></td>
                            </tr>
                            <tr>
                                <th>Resale Price</th>
                                <td><strong class="text-primary"><?php echo formatPrice($transaction['resale_price']); ?></strong></td>
                            </tr>
                            <tr>
                                <th>Transaction Month</th>
                                <td><?php echo $transaction['month']; ?></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> <strong>Price per sqm:</strong> 
                        <?php echo formatPrice($transaction['resale_price'] / $transaction['floor_area_sqm']); ?>
                    </div>
                </div>
            </div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-light">
        <h4 class="mb-0"><i class="fas fa-comments"></i> Reviews & Comments</h4>
    </div>
    <div class="card-body">

        <h5 class="mb-3">Leave a Review</h5>
        
        <form action="submit_review.php" method="POST">
            
            <input type="hidden" name="town" value="<?php echo htmlspecialchars($transaction['town_name']); ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="user_name" class="form-label">Your Name</label>
                    <input type="text" class="form-control" id="user_name" name="user_name" placeholder="E.g., Alvin K." required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="rating" class="form-label">Rating (1-5)</label>
                    <select class="form-select" id="rating" name="rating" required>
                        <option value="" disabled selected>Select a rating...</option>
                        <option value="5">★★★★★ (Excellent)</option>
                        <option value="4">★★★★☆ (Good)</option>
                        <option value="3">★★★☆☆ (Average)</option>
                        <option value="2">★★☆☆☆ (Poor)</option>
                        <option value="1">★☆☆☆☆ (Terrible)</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="review_text" class="form-label">Your Review</label>
                <textarea class="form-control" id="review_text" name="review_text" rows="3" placeholder="What did you think about this area?" required></textarea>
            </div>
            
            <div class="mb-3">
                <label for="tags" class="form-label">Tags</label>
                <input type="text" class="form-control" id="tags" name="tags" placeholder="E.g., quiet, family-friendly, good_food">
                <small class="form-text text-muted">Separate tags with a comma (,)</small>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> Submit Review
            </button>
        </form>

        <hr class="my-4">

        <h5 class="mb-3">All Reviews for <?php echo htmlspecialchars($transaction['town_name']); ?></h5>

        <?php
        // 1. Get the town name from the $transaction
        $current_town = $transaction['town_name'];

        // 2. Fetch all reviews for this town
        $reviews = getReviewsByTown($current_town);

        // 3. Check if any reviews were found
        if (empty($reviews)) {
            echo "<p class='text-muted'>No reviews yet for this town. Be the first!</p>";
        } else {
            // 4. Loop through each review and display it
            foreach ($reviews as $review) {
                // Ensure rating is an integer between 1 and 5
                $rating = max(1, min(5, intval($review['rating'] ?? 0)));
                $rating_stars = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
        ?>
                <div class="d-flex mb-3">
                    <div class="flex-shrink-0">
                        <i class="fas fa-user-circle fa-3x text-muted"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="fw-bold mb-0">
                            <?php echo htmlspecialchars($review['user_name']); ?>
                            <span class="ms-2 text-warning"><?php echo $rating_stars; ?></span>
                        </h6>
                        
                        <small class="text-muted">
                            <?php 
                            if (isset($review['created_at'])) {
                                echo $review['created_at']->toDateTime()->format('F j, Y'); 
                            } else {
                                echo 'Date unknown';
                            }
                            ?>
                        </small>
                        
                        <p><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                        
                        <?php if (!empty($review['tags'])): ?>
                        <div>
                            <?php foreach ($review['tags'] as $tag): ?>
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        <div class="mt-2">
                        <a href="edit-review.php?id=<?php echo $review['_id']; ?>&town=<?php echo urlencode($current_town); ?>&transaction_id=<?php echo $transaction_id; ?>"
                           class="btn btn-outline-primary btn-sm me-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="delete-review.php?id=<?php echo $review['_id']; ?>&town=<?php echo urlencode($current_town); ?>"
                           class="btn btn-outline-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this review?');">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </div>
                    </div>
                </div>
                <hr>
        <?php
            } // End of foreach loop
        } // End of else
        ?>
        
        </div>
</div>

            </div> <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-envelope"></i> Contact Us</h5>
                </div>
                <div class="card-body">
                    <p>Interested in similar HDB flats? Contact us for more information about resale transactions in this area.</p>
                    <a href="contact.php" class="btn btn-primary w-100">
                        <i class="fas fa-paper-plane"></i> Send Inquiry
                    </a>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Quick Stats</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Price per sqm</small>
                        <h5 class="mb-0 text-primary">
                            <?php echo formatPrice($transaction['resale_price'] / $transaction['floor_area_sqm']); ?>
                        </h5>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <small class="text-muted">Lease Balance</small>
                        <p class="mb-0"><?php echo htmlspecialchars($transaction['remaining_lease']); ?></p>
                    </div>
                    <hr>
                    <div>
                        <small class="text-muted">Sold On</small>
                        <p class="mb-0"><?php echo $transaction['month']; ?></p>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <a href="properties.php" class="btn btn-outline-primary w-100 mb-2">
                        <i class="fas fa-arrow-left"></i> Back to Listings
                    </a>
                    <a href="search.php" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-search"></i> Search Similar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>