<?php
require_once '../includes/db-config.php';
require_once '../includes/functions.php';

$page_title = 'HDB Analytics Dashboard';

// Use hardcoded stats for instant load (no database calculation!)
$stats = [
    'total_transactions' => 968319,
    'avg_price' => 493821,
    'min_price' => 5000,
    'max_price' => 1658888
];

$featuredTransactions = getFeaturedTransactions(6);
$popularSearches = getPopularSearches(3); // Fetch popular searches
?>

<?php include '../includes/header.php'; ?>

<div class="hero-section">
    <div class="container">
        <div class="hero-content text-center text-white">
            <h1 class="display-4 fw-bold mb-4">HDB Resale Analytics</h1>
            <p class="lead mb-4">Explore comprehensive HDB resale transaction data and market insights</p>
            
            <div class="search-box bg-white p-4 rounded shadow">
                <form action="search.php" method="GET" class="row g-3" id="main-search-form">
                    <div class="col-md-8 position-relative">
                        <input type="text" class="form-control form-control-lg" name="search" id="main-search-input"
                               placeholder="Search by town, street name, or block number...">
                        
                        <?php if (!empty($popularSearches)): ?>
                        <div id="search-history" class="list-group mt-1" style="display: none; position: absolute; z-index: 1000; width: 100%; text-align: left;">
                            <span class="list-group-item list-group-item-light"><strong>Popular Searches</strong></span>
                            <?php foreach ($popularSearches as $search): ?>
                                <a href="search.php?search=<?php echo urlencode($search['_id']); ?>" class="list-group-item list-group-item-action">
                                    <i class="fas fa-history me-2 text-muted"></i>
                                    <?php echo htmlspecialchars($search['_id']); ?>

                                </a>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-search"></i> Search Transactions
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <div class="text-primary mb-2">
                        <i class="fas fa-home fa-3x"></i>
                    </div>
                    <h3 class="fw-bold"><?php echo number_format($stats['total_transactions']); ?></h3>
                    <p class="text-muted mb-0">Total Transactions</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <div class="text-success mb-2">
                        <i class="fas fa-dollar-sign fa-3x"></i>
                    </div>
                    <h3 class="fw-bold"><?php echo formatPrice($stats['avg_price']); ?></h3>
                    <p class="text-muted mb-0">Average Price</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <div class="text-info mb-2">
                        <i class="fas fa-arrow-down fa-3x"></i>
                    </div>
                    <h3 class="fw-bold"><?php echo formatPrice($stats['min_price']); ?></h3>
                    <p class="text-muted mb-0">Lowest Price</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <div class="text-danger mb-2">
                        <i class="fas fa-arrow-up fa-3x"></i>
                    </div>
                    <h3 class="fw-bold"><?php echo formatPrice($stats['max_price']); ?></h3>
                    <p class="text-muted mb-0">Highest Price</p>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold">Recent Resale Transactions</h2>
        <p class="text-muted">Latest HDB resale transactions across Singapore</p>
    </div>

    <div class="row g-4">
        <?php foreach ($featuredTransactions as $transaction): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card property-card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-primary"><?php echo htmlspecialchars($transaction['flat_type']); ?></span>
                        <span class="badge bg-success"><?php echo htmlspecialchars($transaction['town_name']); ?></span>
                    </div>
                    <h5 class="card-title">Block <?php echo htmlspecialchars($transaction['block']); ?></h5>
                    <p class="text-muted mb-2">
                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($transaction['street_name']); ?>
                    </p>
                    <div class="property-features mb-3">
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-bed"></i> 
                                <?php 
                                // Extract room count from flat_type (e.g., "3 ROOM" -> "3")
                                if (preg_match('/^(\d+)\s+ROOM/', $transaction['flat_type'], $matches)) {
                                    echo $matches[1] . ' Rooms';
                                } else {
                                    echo htmlspecialchars($transaction['flat_type']);
                                }
                                ?>
                            </small>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted"><i class="fas fa-ruler-combined"></i> <?php echo formatNumber($transaction['floor_area_sqm']); ?> sqm</small>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted"><i class="fas fa-building"></i> <?php echo htmlspecialchars($transaction['storey_range']); ?></small>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted"><i class="fas fa-calendar"></i> Lease: <?php echo $transaction['lease_commence_year']; ?></small>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted"><i class="fas fa-clock"></i> <?php echo htmlspecialchars($transaction['remaining_lease']); ?></small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="text-primary mb-0"><?php echo formatPrice($transaction['resale_price']); ?></h4>
                        <a href="property-detail.php?id=<?php echo $transaction['resale_id']; ?>" 
                           class="btn btn-outline-primary btn-sm">View Details</a>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">Sold: <?php echo $transaction['month']; ?></small>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-5">
        <a href="properties.php" class="btn btn-primary btn-lg">
            View All Transactions <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

<div class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">About HDB Analytics</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="feature-icon mb-3">
                    <i class="fas fa-chart-line fa-3x text-primary"></i>
                </div>
                <h4>Comprehensive Data</h4>
                <p class="text-muted">Access to extensive HDB resale transaction records across all Singapore towns</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="feature-icon mb-3">
                    <i class="fas fa-search-location fa-3x text-primary"></i>
                </div>
                <h4>Advanced Search</h4>
                <p class="text-muted">Filter by town, flat type, price range, and more to find relevant data</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="feature-icon mb-3">
                    <i class="fas fa-database fa-3x text-primary"></i>
                </div>
                <h4>Real Market Insights</h4>
                <p class="text-muted">Analyze trends and patterns in HDB resale market transactions</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('main-search-input');
    const searchHistory = document.getElementById('search-history');

    if (searchInput && searchHistory) {
        // Show history on focus
        searchInput.addEventListener('focus', function() {
            searchHistory.style.display = 'block';
        });

        // Hide history when clicking outside
        document.addEventListener('click', function(event) {
            if (!searchInput.contains(event.target) && !searchHistory.contains(event.target)) {
                searchHistory.style.display = 'none';
            }
        });
    }
});
</script>

<?php include '../includes/footer.php'; ?>
