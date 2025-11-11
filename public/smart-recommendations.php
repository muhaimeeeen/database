<?php
require_once '../includes/db-config.php';
require_once '../includes/functions.php'; // This file should include db-functions.php

$page_title = 'Smart Recommendations';

// Get max price from query or default
$maxPrice = $_GET['max_price'] ?? 500000;
$maxPrice = (int)$maxPrice;

// Get flat type from query
$flatTypeId = $_GET['flat_type_id'] ?? '';
$flatTypeId = $flatTypeId ? (int)$flatTypeId : null;

// Get data for the form dropdowns
$flatTypes = getFlatTypes(); // Assumes getFlatTypes() is in db-functions.php

// Get the new advanced recommendations
$recommendations = getAdvancedRecommendations($maxPrice, $flatTypeId, 5);

?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4"><i class="fas fa-lightbulb"></i> Smart Town Recommendations</h1>
    
    <form method="GET" class="mb-4 p-4 border rounded bg-light">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="max_price" class="form-label">Your Maximum Budget (SGD):</label>
                <input 
                    type="number" class="form-control" 
                    name="max_price" id="max_price" 
                    value="<?php echo htmlspecialchars($maxPrice); ?>" 
                    min="100000"
                    step="10000"
                >
            </div>
            <div class="col-md-6">
                <label for="flat_type_id" class="form-label">Preferred Flat Type:</label>
                <select name="flat_type_id" id="flat_type_id" class="form-select">
                    <option value="">All Flat Types</option>
                    <?php foreach ($flatTypes as $type): ?>
                        <option value="<?php echo $type['flat_type_id']; ?>" <?php echo ($flatTypeId == $type['flat_type_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($type['flat_type']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3">
            <i class="fas fa-search"></i> Get Recommendations
        </button>
    </form>

    <?php if (empty($recommendations)): ?>
        <div class="alert alert-warning">
            No towns found matching your criteria. Try a higher budget or a different flat type.
        </div>
    <?php else: ?>
        <p class="text-muted">
            Showing towns with at least 5 available units matching your criteria, sorted by most units and best value (price/sqm).
        </p>
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Town</th>
                    <th>Available Flats</th>
                    <th>Average Price</th>
                    <th>Avg. Price / sqm</th>
                    <th>Price Range</th>
                    <th>View Properties</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recommendations as $town): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($town['town_name']); ?></strong></td>
                        <td><?php echo number_format($town['available_units']); ?></td>
                        <td><?php echo formatPrice($town['avg_price']); ?></td>
                        <td><strong><?php echo formatPrice($town['avg_psm']); ?> / sqm</strong></td>
                        <td><?php echo formatPrice($town['min_price']) . ' - ' . formatPrice($town['max_price']); ?></td>
                        <td>
                            <?php
                                // Build the search link, passing all relevant filters
                                $search_params = [
                                    'town_id' => $town['town_id'], // Use town_id for search.php
                                    'max_price' => $maxPrice,
                                    'flat_type_id' => $flatTypeId
                                ];
                                $search_query = http_build_query(array_filter($search_params));
                            ?>
                            <a href="search.php?<?php echo $search_query; ?>" 
                               class="btn btn-sm btn-outline-primary">View Properties</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>