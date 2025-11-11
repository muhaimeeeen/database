<?php
require_once '../../includes/db-config.php';
require_once '../../includes/functions.php';

$page_title = 'Admin Dashboard';
$is_admin = true;

// Get paginated transactions for admin table (default page 1, 20 per page)
$page = $_GET['page'] ?? 1;
$allTransactions = getAllTransactions($page, 20);

// Use hardcoded stats for instant load (same as homepage)
$stats = [
    'total_transactions' => 968319,
    'avg_price' => 493821,
    'min_price' => 50000,
    'max_price' => 1500000
];

// Count transactions on current page
$totalTransactions = count($allTransactions);

// Handle success/error messages
$message = '';
$messageType = '';
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'added':
            $message = 'HDB transaction successfully added!';
            $messageType = 'success';
            break;
        case 'updated':
            $message = 'HDB transaction successfully updated!';
            $messageType = 'success';
            break;
        case 'deleted':
            $message = 'HDB transaction successfully deleted!';
            $messageType = 'success';
            break;
    }
}
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'notfound':
            $message = 'Transaction not found.';
            $messageType = 'danger';
            break;
        case 'deletefailed':
            $message = 'Failed to delete transaction.';
            $messageType = 'danger';
            break;
    }
}
?>

<?php include '../../includes/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-tachometer-alt"></i> HDB Analytics Admin Dashboard</h1>
        <a href="add-property.php" class="btn btn-primary btn-lg">
            <i class="fas fa-plus"></i> Add New Transaction
        </a>
    </div>

    <?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
        <i class="fas fa-<?php echo $messageType == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0 bg-primary text-white">
                <div class="card-body">
                    <h2 class="fw-bold"><?php echo number_format($stats['total_transactions']); ?></h2>
                    <p class="mb-0">Total Transactions</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0 bg-success text-white">
                <div class="card-body">
                    <h2 class="fw-bold"><?php echo formatPrice($stats['avg_price']); ?></h2>
                    <p class="mb-0">Average Price</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0 bg-info text-white">
                <div class="card-body">
                    <h2 class="fw-bold"><?php echo formatPrice($stats['min_price']); ?></h2>
                    <p class="mb-0">Lowest Price</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0 bg-danger text-white">
                <div class="card-body">
                    <h2 class="fw-bold"><?php echo formatPrice($stats['max_price']); ?></h2>
                    <p class="mb-0">Highest Price</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-list"></i> All HDB Resale Transactions</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Town</th>
                            <th>Block</th>
                            <th>Street</th>
                            <th>Flat Type</th>
                            <th>Floor Area</th>
                            <th>Resale Price</th>
                            <th>Month</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($allTransactions) > 0): ?>
                            <?php foreach ($allTransactions as $transaction): ?>
                            <tr>
                                <td><?php echo $transaction['resale_id']; ?></td>
                                <td><?php echo htmlspecialchars($transaction['town_name']); ?></td>
                                <td><?php echo htmlspecialchars($transaction['block']); ?></td>
                                <td><?php echo htmlspecialchars($transaction['street_name']); ?></td>
                                <td><span class="badge bg-primary"><?php echo htmlspecialchars($transaction['flat_type']); ?></span></td>
                                <td><?php echo formatNumber($transaction['floor_area_sqm']); ?> sqm</td>
                                <td class="fw-bold"><?php echo formatPrice($transaction['resale_price']); ?></td>
                                <td><?php echo $transaction['month']; ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="../property-detail.php?id=<?php echo $transaction['resale_id']; ?>" 
                                           class="btn btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit-property.php?id=<?php echo $transaction['resale_id']; ?>" 
                                           class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete-property.php?id=<?php echo $transaction['resale_id']; ?>" 
                                           class="btn btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this transaction?');" 
                                           title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No transactions found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <?php if (count($allTransactions) > 0): ?>
    <nav aria-label="Page navigation" class="mt-4">
        <ul class="pagination justify-content-center">
            <?php
            $currentPage = $_GET['page'] ?? 1;
            $totalPages = ceil($stats['total_transactions'] / 20);
            
            // Previous button
            if ($currentPage > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $currentPage - 1; ?>">
                        <i class="fas fa-chevron-left"></i> Previous
                    </a>
                </li>
            <?php endif; ?>
            
            <?php
            // Show page numbers (current page ± 2)
            $startPage = max(1, $currentPage - 2);
            $endPage = min($totalPages, $currentPage + 2);
            
            for ($i = $startPage; $i <= $endPage; $i++): ?>
                <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
            
            <!-- Next button -->
            <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $currentPage + 1; ?>">
                        Next <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="../index.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Homepage
        </a>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
