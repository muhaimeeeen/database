<?php
require_once '../includes/db-config.php';
require_once '../includes/functions.php';

$page_title = 'Smart Recommendations';

// Get parameters from query or set defaults
$maxPrice = (int)($_GET['max_price'] ?? 500000);
$flatTypeId = $_GET['flat_type_id'] ?? '';
$flatTypeId = $flatTypeId ? (int)$flatTypeId : null;
$minSqm = (int)($_GET['min_sqm'] ?? 0);
$minSqm = $minSqm > 0 ? $minSqm : null;
$sortBy = $_GET['sort_by'] ?? 'value';

// Get data for the form dropdowns
$flatTypes = getFlatTypes(); 

// ** MODIFICATION 1 **
// Call the function with 'null' as the limit to get ALL results
$recommendations = getAdvancedRecommendations($maxPrice, $flatTypeId, $minSqm, $sortBy, null); 

// Prepare data for the chart
$chartLabels = [];
$chartData_psm = [];
$bestValueTown = 'N/A';
$mostUnitsTown = 'N/A';
$totalTownsFound = 0;

if (!empty($recommendations)) {
    $totalTownsFound = count($recommendations);

    // ** MODIFICATION 2 **
    // More efficient way to get key insights by querying the DB for the top 1
    $bestValueTownData = getAdvancedRecommendations($maxPrice, $flatTypeId, $minSqm, 'value', 1);
    $bestValueTown = $bestValueTownData[0]['town_name'] ?? 'N/A';
    
    $mostUnitsTownData = getAdvancedRecommendations($maxPrice, $flatTypeId, $minSqm, 'units', 1);
    $mostUnitsTown = $mostUnitsTownData[0]['town_name'] ?? 'N/A';

    // For the chart, let's only show the top 10 from the sorted list to keep it readable
    $chartRecommendations = array_slice($recommendations, 0, 10);
    $chartLabels = array_column($chartRecommendations, 'town_name');
    $chartData_psm = array_column($chartRecommendations, 'avg_psm');
}
?>

<?php include '../includes/header.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container my-5">
    <h1 class="mb-4"><i class="fas fa-lightbulb"></i> Smart Town Recommendations</h1>
    
    <form method="GET" class="mb-4 p-4 border rounded bg-light">
        <div class="row g-3">
            <div class="col-md-4">
                <label for="max_price" class="form-label">Max Budget (SGD):</label>
                <input 
                    type="number" class="form-control" 
                    name="max_price" id="max_price" 
                    value="<?php echo htmlspecialchars($maxPrice); ?>" 
                    min="100000" step="10000"
                >
            </div>
            <div class="col-md-4">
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
            <div class="col-md-4">
                <label for="min_sqm" class="form-label">Minimum Size (sqm):</label>
                <input 
                    type="number" class="form-control" 
                    name="min_sqm" id="min_sqm" 
                    value="<?php echo $minSqm ? htmlspecialchars($minSqm) : ''; ?>" 
                    placeholder="Any size"
                    min="30" step="5"
                >
            </div>
            <div class="col-md-4">
                <label for="sort_by" class="form-label">Sort By:</label>
                <select name="sort_by" id="sort_by" class="form-select">
                    <option value="value" <?php echo ($sortBy == 'value') ? 'selected' : ''; ?>>Best Value (Lowest $/sqm)</option>
                    <option value="price" <?php echo ($sortBy == 'price') ? 'selected' : ''; ?>>Lowest Average Price</option>
                    <option value="units" <?php echo ($sortBy == 'units') ? 'selected' : ''; ?>>Most Available Units</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3">
            <i class="fas fa-search"></i> Get Recommendations
        </button>
    </form>

    <?php if (empty($recommendations)): ?>
        <div class="alert alert-warning">
            No towns found matching your criteria. Try a higher budget or removing some filters.
        </div>
    <?php else: ?>
        
        <div class="row mb-4 g-4">
            <div class="col-lg-7">
                <h3 class="mb-3">Value Comparison (Top 10)</h3>
                <div class="p-3 border rounded">
                    <canvas id="psmChart"></canvas>
                </div>
            </div>
            <div class="col-lg-5">
                <h3 class="mb-3">Key Insights</h3>
                <div class="card bg-light">
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item bg-light">
                                <i class="fas fa-search-dollar me-2 text-success"></i>
                                <strong>Best Value:</strong>
                                <span class="float-end text-success fs-5"><?php echo htmlspecialchars($bestValueTown); ?></span>
                            </li>
                            <li class="list-group-item bg-light">
                                <i class="fas fa-warehouse me-2 text-primary"></i>
                                <strong>Most Units:</strong>
                                <span class="float-end text-primary fs-5"><?php echo htmlspecialchars($mostUnitsTown); ?></span>
                            </li>
                            <li class="list-group-item bg-light">
                                <i class="fas fa-list-ol me-2 text-muted"></i>
                                <strong>Towns Found:</strong>
                                <span class="float-end fs-5"><?php echo $totalTownsFound; ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <h3 class="mb-3">All Matching Towns (<?php echo $totalTownsFound; ?>)</h3>
        <p class="text-muted">
            Showing all towns with at least 5 available units matching your criteria, sorted by <strong><?php echo htmlspecialchars(ucfirst($sortBy)); ?></strong>.
        </p>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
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
                        <tr class="<?php echo ($town['town_name'] == $bestValueTown) ? 'table-success' : ''; ?>">
                            <td><strong><?php echo htmlspecialchars($town['town_name']); ?></strong></td>
                            <td><?php echo number_format($town['available_units']); ?></td>
                            <td><?php echo formatPrice($town['avg_price']); ?></td>
                            <td><strong><?php echo formatPrice($town['avg_psm']); ?> / sqm</strong></td>
                            <td><?php echo formatPrice($town['min_price']) . ' - ' . formatPrice($town['max_price']); ?></td>
                            <td>
                                <?php
                                    $search_params = [
                                        'town' => $town['town_name'], // Pass town name, not ID
                                        'max_price' => $maxPrice,
                                        'flat_type_id' => $flatTypeId,
                                        'min_sqm' => $minSqm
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
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('psmChart').getContext('2d');
            const psmChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($chartLabels); ?>,
                    datasets: [{
                        label: 'Avg. Price / sqm (SGD)',
                        data: <?php echo json_encode($chartData_psm); ?>,
                        backgroundColor: 'rgba(0, 123, 255, 0.7)',
                        borderColor: 'rgba(0, 123, 255, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y', // Makes the bar chart horizontal
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ` $${context.formattedValue} / sqm`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: false, 
                            ticks: {
                                callback: function(value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        });
        </script>

    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>