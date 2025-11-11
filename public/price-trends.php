<?php
require_once '../includes/db-config.php';
require_once '../includes/functions.php';

$page_title = 'HDB Price Trends';

// Get all towns for dropdown
$towns = getTowns();

// Get selected town (if any)
$selectedTownId = $_GET['town_id'] ?? null;

// Get price trend data
if ($selectedTownId) {
    $trendData = getPriceTrendsByYear($selectedTownId);
    $selectedTownName = '';
    foreach ($towns as $town) {
        if ($town['town_id'] == $selectedTownId) {
            $selectedTownName = $town['town_name'];
            break;
        }
    }
} else {
    $trendData = getPriceTrendsByYear();
    $selectedTownName = 'All Towns';
}

// Prepare data for Chart.js
$years = [];
$prices = [];
foreach ($trendData as $row) {
    $years[] = $row['year'];
    $prices[] = $row['avg_price'];
}
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="display-5"><i class="fas fa-chart-line"></i> HDB Price Trends</h1>
            <p class="lead">Average resale prices from 2000 to <?php echo date('Y'); ?></p>
        </div>
        <div class="col-md-4">
            <form method="GET">
                <label class="form-label">Filter by Town:</label>
                <select name="town_id" class="form-select" onchange="this.form.submit()">
                    <option value="">All Towns</option>
                    <?php foreach ($towns as $town): ?>
                        <option value="<?php echo $town['town_id']; ?>" 
                                <?php echo ($selectedTownId == $town['town_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($town['town_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
    </div>

    <!-- Chart Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Average HDB Resale Price: <?php echo $selectedTownName; ?></h5>
        </div>
        <div class="card-body">
            <canvas id="priceChart" height="100"></canvas>
        </div>
    </div>

    <!-- Statistics Summary -->
    <div class="row g-4">
        <?php if (count($trendData) > 0): 
            $firstYear = $trendData[0];
            $lastYear = $trendData[count($trendData) - 1];
            $priceChange = $lastYear['avg_price'] - $firstYear['avg_price'];
            $percentChange = ($priceChange / $firstYear['avg_price']) * 100;
        ?>
        <div class="col-md-3">
            <div class="card text-center border-primary">
                <div class="card-body">
                    <h6 class="text-muted">Starting Price (<?php echo $firstYear['year']; ?>)</h6>
                    <h4 class="text-primary"><?php echo formatPrice($firstYear['avg_price']); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-success">
                <div class="card-body">
                    <h6 class="text-muted">Current Price (<?php echo $lastYear['year']; ?>)</h6>
                    <h4 class="text-success"><?php echo formatPrice($lastYear['avg_price']); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-info">
                <div class="card-body">
                    <h6 class="text-muted">Price Change</h6>
                    <h4 class="<?php echo ($priceChange >= 0) ? 'text-success' : 'text-danger'; ?>">
                        <?php echo ($priceChange >= 0) ? '+' : ''; ?><?php echo formatPrice($priceChange); ?>
                    </h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-warning">
                <div class="card-body">
                    <h6 class="text-muted">% Change</h6>
                    <h4 class="<?php echo ($percentChange >= 0) ? 'text-success' : 'text-danger'; ?>">
                        <?php echo ($percentChange >= 0) ? '+' : ''; ?><?php echo number_format($percentChange, 1); ?>%
                    </h4>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Data Table -->
    <div class="card shadow-sm mt-4">
        <div class="card-header">
            <h5 class="mb-0">Yearly Breakdown</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Year</th>
                            <th>Average Price</th>
                            <th>Transactions</th>
                            <th>Year-over-Year Change</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $prevPrice = null;
                        foreach ($trendData as $row): 
                            $yoyChange = 0;
                            if ($prevPrice !== null) {
                                $yoyChange = (($row['avg_price'] - $prevPrice) / $prevPrice) * 100;
                            }
                        ?>
                        <tr>
                            <td><strong><?php echo $row['year']; ?></strong></td>
                            <td><?php echo formatPrice($row['avg_price']); ?></td>
                            <td><?php echo number_format($row['transaction_count']); ?></td>
                            <td>
                                <?php if ($prevPrice !== null): ?>
                                    <span class="badge bg-<?php echo ($yoyChange >= 0) ? 'success' : 'danger'; ?>">
                                        <?php echo ($yoyChange >= 0) ? '+' : ''; ?><?php echo number_format($yoyChange, 1); ?>%
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php 
                            $prevPrice = $row['avg_price'];
                        endforeach; 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Price Trend Chart
const ctx = document.getElementById('priceChart').getContext('2d');
const priceChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($years); ?>,
        datasets: [{
            label: 'Average Resale Price',
            data: <?php echo json_encode($prices); ?>,
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.1)',
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointRadius: 5,
            pointHoverRadius: 7
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            title: {
                display: true,
                text: 'HDB Resale Price Trends (2000-<?php echo date('Y'); ?>)',
                font: {
                    size: 18
                }
            },
            legend: {
                display: true,
                position: 'top'
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                callbacks: {
                    label: function(context) {
                        return 'Avg Price: $' + context.parsed.y.toLocaleString();
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: false,
                ticks: {
                    callback: function(value) {
                        return '$' + (value / 1000).toFixed(0) + 'K';
                    }
                },
                title: {
                    display: true,
                    text: 'Price (SGD)'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Year'
                }
            }
        },
        interaction: {
            mode: 'nearest',
            axis: 'x',
            intersect: false
        }
    }
});
</script>

<?php include '../includes/footer.php'; ?>
