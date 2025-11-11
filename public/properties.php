<?php
require_once '../includes/db-config.php';
require_once '../includes/functions.php';

$page_title = 'HDB Resale Transactions';

$filters = [];
if (isset($_GET['town_id'])) $filters['town_id'] = $_GET['town_id'];
if (isset($_GET['flat_type_id'])) $filters['flat_type_id'] = $_GET['flat_type_id'];
if (isset($_GET['min_price'])) $filters['min_price'] = $_GET['min_price'];
if (isset($_GET['max_price'])) $filters['max_price'] = $_GET['max_price'];
if (isset($_GET['num_rooms'])) $filters['num_rooms'] = $_GET['num_rooms'];
if (isset($_GET['sort'])) $filters['sort'] = $_GET['sort'];
if (isset($_GET['order'])) $filters['order'] = $_GET['order'];

// Log the search query if filters are present
if (!empty($filters)) {
    logSearchQuery($filters);
}

$page = $_GET['page'] ?? 1;
$limit = 20;
$transactions = searchTransactions($filters, $page, $limit);
$towns = getTowns();
$flatTypes = getFlatTypes();
?>

<?php include '../includes/header.php'; ?>

<div class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4">HDB Resale Transactions</h1>
        <p class="lead">Browse all HDB resale transactions across Singapore</p>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-filter"></i> Filter Transactions</h5>
                </div>
                <div class="card-body">
                    <form action="" method="GET">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Town</label>
                            <select name="town_id" class="form-select">
                                <option value="">All Towns</option>
                                <?php foreach ($towns as $town): ?>
                                <option value="<?php echo $town['town_id']; ?>" 
                                    <?php echo (isset($filters['town_id']) && $filters['town_id'] == $town['town_id']) ? 'selected' : ''; ?>>
                                    <?php echo $town['town_name']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Flat Type</label>
                            <select name="flat_type_id" class="form-select">
                                <option value="">All Types</option>
                                <?php foreach ($flatTypes as $type): ?>
                                <option value="<?php echo $type['flat_type_id']; ?>" 
                                    <?php echo (isset($filters['flat_type_id']) && $filters['flat_type_id'] == $type['flat_type_id']) ? 'selected' : ''; ?>>
                                    <?php echo $type['flat_type']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Price Range</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="min_price" class="form-control" 
                                           placeholder="Min" value="<?php echo $filters['min_price'] ?? ''; ?>">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="max_price" class="form-control" 
                                           placeholder="Max" value="<?php echo $filters['max_price'] ?? ''; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Sort By</label>
                            <select name="sort" class="form-select">
                                <option value="">Default</option>
                                <option value="resale_price" <?php echo (isset($filters['sort']) && $filters['sort'] == 'resale_price') ? 'selected' : ''; ?>>Price</option>
                                <option value="floor_area_sqm" <?php echo (isset($filters['sort']) && $filters['sort'] == 'floor_area_sqm') ? 'selected' : ''; ?>>Floor Area</option>
                                <option value="month" <?php echo (isset($filters['sort']) && $filters['sort'] == 'month') ? 'selected' : ''; ?>>Date</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Order</label>
                            <select name="order" class="form-select">
                                <option value="asc" <?php echo (isset($filters['order']) && $filters['order'] == 'asc') ? 'selected' : ''; ?>>Ascending</option>
                                <option value="desc" <?php echo (isset($filters['order']) && $filters['order'] == 'desc') ? 'selected' : ''; ?>>Descending</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-search"></i> Apply Filters
                        </button>
                        <a href="properties.php" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4><?php echo count($transactions); ?> Transactions Showing (Page <?php echo $_GET['page'] ?? 1; ?>)</h4>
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
                                        <i class="fas fa-ruler-combined"></i> <?php echo formatNumber($transaction['floor_area_sqm']); ?> sqm
                                    </div>
                                    <div class="mb-1">
                                        <i class="fas fa-building"></i> <?php echo htmlspecialchars($transaction['storey_range']); ?>
                                    </div>
                                    <div class="mb-1">
                                        <i class="fas fa-home"></i> <?php echo htmlspecialchars($transaction['flat_model']); ?>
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
                            <p>Try adjusting your filters to see more results.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if (count($transactions) > 0): ?>
            <nav aria-label="Page navigation" class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php
                    $currentPage = $_GET['page'] ?? 1;
                    $totalPages = 50; // Adjust based on your needs
                    
                    // Previous button
                    if ($currentPage > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?php echo http_build_query(array_merge($filters, ['page' => $currentPage - 1])); ?>">
                                <i class="fas fa-chevron-left"></i> Previous
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php
                    // Show page numbers (current page ± 2)
                    $startPage = max(1, $currentPage - 2);
                    $endPage = min($totalPages, $currentPage + 2);
                    
                    if ($startPage > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?php echo http_build_query(array_merge($filters, ['page' => 1])); ?>">1</a>
                        </li>
                        <?php if ($startPage > 2): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                            <a class="page-link" href="?<?php echo http_build_query(array_merge($filters, ['page' => $i])); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if ($endPage < $totalPages): ?>
                        <?php if ($endPage < $totalPages - 1): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif; ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?php echo http_build_query(array_merge($filters, ['page' => $totalPages])); ?>">
                                <?php echo $totalPages; ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Next button -->
                    <?php if ($currentPage < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?php echo http_build_query(array_merge($filters, ['page' => $currentPage + 1])); ?>">
                                Next <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
