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

include '../includes/header.php'; 
?>

<div class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4">Town Comparison Tool</h1>
        <p class="lead">Compare HDB resale data side-by-side.</p>
    </div>
</div>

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
    <div class="card shadow-sm">
        <div class="card-header">
            <h4>Comparison: <?php echo htmlspecialchars($town1_data['town_name']); ?> vs. <?php echo htmlspecialchars($town2_data['town_name']); ?></h4>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th style="width: 30%;">Metric</th>
                        <th style="width: 35%;"><?php echo htmlspecialchars($town1_data['town_name']); ?></th>
                        <th style="width: 35%;"><?php echo htmlspecialchars($town2_data['town_name']); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Average Price</strong></td>
                        <td><?php echo formatPrice($town1_data['stats']['avg_price']); ?></td>
                        <td><?php echo formatPrice($town2_data['stats']['avg_price']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Price Range (Min)</strong></td>
                        <td><?php echo formatPrice($town1_data['stats']['min_price']); ?></td>
                        <td><?php echo formatPrice($town2_data['stats']['min_price']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Price Range (Max)</strong></td>
                        <td><?php echo formatPrice($town1_data['stats']['max_price']); ?></td>
                        <td><?php echo formatPrice($town2_data['stats']['max_price']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Flat Types Available</strong></td>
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
    
    <?php elseif ($town1_id || $town2_id): // Show this if only one town is selected ?>
    <div class="alert alert-info">
        Please select a second town to start the comparison.
    </div>
    
    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>