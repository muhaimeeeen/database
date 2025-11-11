<?php
// Include db-config.php first to load the connection AND db-functions.php
require_once '../includes/db-config.php';
// Then include functions.php for all other helpers
require_once '../includes/functions.php';

$page_title = 'Town Comparison Tool';

// Get all towns for the dropdown menus
$all_towns = getTowns(); // <-- USE THE EXISTING FUNCTION 'getTowns()'

// Check which towns are selected
$town1_id = $_GET['town1'] ?? null;
$town2_id = $_GET['town2'] ?? null;

$town1_data = null;
$town2_data = null;

// If towns are selected, fetch their data
if ($town1_id) {
    $town1_data = getTownComparisonData($town1_id); // This function is in functions.php
}
if ($town2_id) {
    $town2_data = getTownComparisonData($town2_id); // This function is in functions.php
}

// --- NEW: Prepare data for Price Trend Chart ---
$chart_data = null;
if ($town1_data && $town2_data) {
    $trend_raw_data = getPriceTrendsByTown([$town1_id, $town2_id]);
    
    $labels = array_unique(array_column($trend_raw_data, 'year'));
    sort($labels);

    $dataset1 = array_fill_keys($labels, null);
    $dataset2 = array_fill_keys($labels, null);

    foreach ($trend_raw_data as $row) {
        if ($row['town_name'] == $town1_data['town_name']) {
            $dataset1[$row['year']] = $row['avg_price'];
        } elseif ($row['town_name'] == $town2_data['town_name']) {
            $dataset2[$row['year']] = $row['avg_price'];
        }
    }

    $chart_data = [
        'labels' => array_values($labels),
        'datasets' => [
            [
                'label' => htmlspecialchars($town1_data['town_name']),
                'data' => array_values($dataset1),
            ],
            [
                'label' => htmlspecialchars($town2_data['town_name']),
                'data' => array_values($dataset2),
            ]
        ]
    ];
}

include '../includes/header.php'; 
?>

<div class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4">Town Comparison Tool</h1>
        <p class="lead">Compare HDB resale data side-by-side.</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container my-5">
    
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title">Select Towns to Compare</h5>
            <form action="compare.php" method="GET" class="row g-3 align-items-end">
                
                <div class="col-md-5">
                    <label for="town1" class="form-label">Town 1</label>
                    <select id="town1" name="town1" class="form-select" required>
                        <option value="" disabled <?php echo !$town1_id ? 'selected' : ''; ?>>Select a town...</option>
                        <?php foreach ($all_towns as $town): ?>
                            <option value="<?php echo $town['town_id']; ?>" <?php echo ($town1_id == $town['town_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($town['town_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-5">
                    <label for="town2" class="form-label">Town 2</label>
                    <select id="town2" name="town2" class="form-select" required>
                        <option value="" disabled <?php echo !$town2_id ? 'selected' : ''; ?>>Select a town...</option>
                        <?php foreach ($all_towns as $town): ?>
                            <option value="<?php echo $town['town_id']; ?>" <?php echo ($town2_id == $town['town_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($town['town_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Compare
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($town1_data && $town2_data): // Only show table if both towns are selected ?>
    <div class="row g-4">
        <!-- Price Trend Chart -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> Price Trend Comparison (2000-Present)</h5>
                </div>
                <div class="card-body">
                    <canvas id="priceTrendChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Comparison Table -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4>Key Metrics: <?php echo htmlspecialchars($town1_data['town_name']); ?> vs. <?php echo htmlspecialchars($town2_data['town_name']); ?></h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 25%;">Metric</th>
                                    <th style="width: 37.5%;"><?php echo htmlspecialchars($town1_data['town_name']); ?></th>
                                    <th style="width: 37.5%;"><?php echo htmlspecialchars($town2_data['town_name']); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong><i class="fas fa-dollar-sign text-muted me-2"></i>Average Price</strong></td>
                                    <td><?php echo formatPrice($town1_data['stats']['avg_price']); ?></td>
                                    <td><?php echo formatPrice($town2_data['stats']['avg_price']); ?></td>
                                </tr>
                                <tr class="table-info">
                                    <td><strong><i class="fas fa-tag text-muted me-2"></i>Average Price / sqm</strong></td>
                                    <td><strong><?php echo formatPrice($town1_data['stats']['avg_psm']); ?></strong></td>
                                    <td><strong><?php echo formatPrice($town2_data['stats']['avg_psm']); ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fas fa-arrows-alt-v text-muted me-2"></i>Price Range</strong></td>
                                    <td><?php echo formatPrice($town1_data['stats']['min_price']); ?> - <?php echo formatPrice($town1_data['stats']['max_price']); ?></td>
                                    <td><?php echo formatPrice($town2_data['stats']['min_price']); ?> - <?php echo formatPrice($town2_data['stats']['max_price']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fas fa-exchange-alt text-muted me-2"></i>Total Transactions</strong></td>
                                    <td><?php echo formatNumber($town1_data['stats']['total_transactions']); ?></td>
                                    <td><?php echo formatNumber($town2_data['stats']['total_transactions']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fas fa-home text-muted me-2"></i>Flat Types Available</strong></td>
                                    <td>
                                        <?php echo implode(', ', $town1_data['flat_types']); ?>
                                    </td>
                                    <td>
                                        <?php echo implode(', ', $town2_data['flat_types']); ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php elseif ($town1_id || $town2_id): // Show this if only one town is selected ?>
    <div class="alert alert-info">
        Please select a second town to start the comparison.
    </div>
    
    <?php endif; ?>

    <?php if ($chart_data): ?>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('priceTrendChart').getContext('2d');
        const chartData = <?php echo json_encode($chart_data); ?>;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: chartData.datasets[0].label,
                        data: chartData.datasets[0].data,
                        borderColor: 'rgba(0, 123, 255, 1)',
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: chartData.datasets[1].label,
                        data: chartData.datasets[1].data,
                        borderColor: 'rgba(25, 135, 84, 1)',
                        backgroundColor: 'rgba(25, 135, 84, 0.1)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        ticks: {
                            callback: function(value) {
                                return '$' + (value / 1000) + 'K';
                            }
                        },
                        title: {
                            display: true,
                            text: 'Average Resale Price'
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