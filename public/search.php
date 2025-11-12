<?php
require_once '../includes/db-config.php';
require_once '../includes/functions.php';

$page_title = 'Search Results';

$filters = [];
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $filters['search'] = trim($_GET['search']);
}
// Also handle town parameter from smart recommendations
if (isset($_GET['town']) && !empty($_GET['town'])) {
    $filters['search'] = trim($_GET['town']);
}
if (isset($_GET['sort'])) {
    $filters['sort'] = $_GET['sort'];
    $filters['order'] = $_GET['order'] ?? 'desc';
}

// Log the search query only if a non-empty search term is provided.
if (!empty($filters['search'])) {
    logSearchQuery($filters);
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;

// Debug: Log the filters being passed
error_log("Search filters: " . print_r($filters, true));

try {
    $transactions = searchTransactions($filters, $page, $limit);
    $search_term = $filters['search'] ?? '';
    
    $popularSearches = getPopularSearches(5);
    
    // Fetch total number of results to calculate total pages
    $totalResults = count(searchTransactions($filters, 1, PHP_INT_MAX));
    $totalPages = ceil($totalResults / $limit);
} catch (Exception $e) {
    error_log("Search error: " . $e->getMessage());
    $transactions = [];
    $search_term = '';
    $popularSearches = [];
    $totalResults = 0;
    $totalPages = 0;
}
?>

<?php include '../includes/header.php'; ?>

<div class="page-header bg-primary text-white py-4">
    <div class="container">
        <h1 class="display-6">Search Results</h1>
        <?php if ($search_term): ?>
        <p class="lead mb-0">Showing results for: "<strong><?php echo htmlspecialchars($search_term); ?></strong>"</p>
        <?php endif; ?>
    </div>
</div>

<div class="container my-5">
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="" method="GET" class="row g-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" name="search" 
                           placeholder="Search by town, street, or block number..." 
                           value="<?php echo htmlspecialchars($search_term); ?>">
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="">Default</option>
                        <option value="resale_price" <?php echo (isset($filters['sort']) && $filters['sort'] == 'resale_price') ? 'selected' : ''; ?>>Price</option>
                        <option value="floor_area_sqm" <?php echo (isset($filters['sort']) && $filters['sort'] == 'floor_area_sqm') ? 'selected' : ''; ?>>Floor Area</option>
                        <option value="month" <?php echo (isset($filters['sort']) && $filters['sort'] == 'month') ? 'selected' : ''; ?>>Date</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="order" class="form-select">
                        <option value="asc" <?php echo (isset($filters['order']) && $filters['order'] == 'asc') ? 'selected' : ''; ?>>Ascending</option>
                        <option value="desc" <?php echo (isset($filters['order']) && $filters['order'] == 'desc') ? 'selected' : ''; ?>>Descending</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="mb-4">
        <?php if (!empty($popularSearches)): ?>
            <strong>Popular Searches:</strong>
            <?php foreach ($popularSearches as $pop_search): ?>
                <a href="search.php?search=<?php echo urlencode($pop_search['_id']); ?>" class="badge bg-secondary text-decoration-none">
                    <?php echo htmlspecialchars($pop_search['_id']); ?>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><?php echo count($transactions); ?> Transactions Found</h4>
        <a href="properties.php" class="btn btn-outline-primary">
            <i class="fas fa-filter"></i> Advanced Filters
        </a>
    </div>

    <div class="row g-4">
        <?php if (count($transactions) > 0): ?>
            <?php foreach ($transactions as $transaction): ?>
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
                        <div class="property-features mb-3 small">
                            <div class="mb-1">
                                <i class="fas fa-home"></i> <?php echo htmlspecialchars($transaction['flat_type']); ?>
                            </div>
                            <div class="mb-1">
                                <i class="fas fa-ruler-combined"></i> <?php echo formatNumber($transaction['floor_area_sqm']); ?> sqm
                            </div>
                            <div class="mb-1">
                                <i class="fas fa-building"></i> <?php echo htmlspecialchars($transaction['storey_range']); ?>
                            </div>
                            <div class="mb-1">
                                <i class="fas fa-calendar"></i> Lease: <?php echo $transaction['lease_commence_year']; ?>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="text-primary mb-0"><?php echo formatPrice($transaction['resale_price']); ?></h5>
                            <a href="property-detail.php?id=<?php echo $transaction['resale_id']; ?>" 
                               class="btn btn-sm btn-outline-primary">View</a>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">Sold: <?php echo $transaction['month']; ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-2"></i>
                    <h5>No transactions found</h5>
                    <p>Try a different search term or browse all transactions.</p>
                    <a href="properties.php" class="btn btn-primary mt-2">
                        Browse All Transactions
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center mt-4">
            <!-- Previous page link -->
            <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
                <a class="page-link" href="?<?php echo http_build_query(array_merge($filters, ['page' => $page - 1])); ?>" tabindex="-1">Previous</a>
            </li>

            <!-- Page number links -->
            <?php
            // Show max 7 pages: current, 3 before and 3 after
            $startPage = max(1, $page - 3);
            $endPage = min($totalPages, $page + 3);

            for ($i = $startPage; $i <= $endPage; $i++): ?>
                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                    <a class="page-link" href="?<?php echo http_build_query(array_merge($filters, ['page' => $i])); ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>

            <!-- Next page link -->
            <li class="page-item <?php if ($page >= $totalPages) echo 'disabled'; ?>">
                <a class="page-link" href="?<?php echo http_build_query(array_merge($filters, ['page' => $page + 1])); ?>">Next</a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>
