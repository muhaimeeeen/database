<?php
require_once '../includes/db-config.php';
require_once '../includes/functions.php';

$page_title = 'HDB Affordability Calculator';

// Initialize variables
$monthlyIncome = $_GET['income'] ?? '';
$downPayment = $_GET['down_payment'] ?? 0;
$loanTenure = $_GET['loan_tenure'] ?? 25;
$interestRate = $_GET['interest_rate'] ?? 2.6;

$results = null;
$affordablePrice = 0;
$monthlyPayment = 0;
$recommendations = [];
$affordableProperties = [];

if (!empty($monthlyIncome) && is_numeric($monthlyIncome)) {
    $monthlyIncome = (float)$monthlyIncome;
    $downPayment = (float)$downPayment;
    $loanTenure = (int)$loanTenure;
    $interestRate = (float)$interestRate;
    
    // Calculate affordable price using Singapore HDB formula
    // Rule of thumb: Monthly mortgage shouldn't exceed 30% of income
    $maxMonthlyPayment = $monthlyIncome * 0.30;
    
    // Calculate loan amount using mortgage formula
    // M = P * [r(1+r)^n] / [(1+r)^n - 1]
    // Where M = monthly payment, P = principal, r = monthly interest rate, n = number of months
    $monthlyRate = ($interestRate / 100) / 12;
    $numPayments = $loanTenure * 12;
    
    if ($monthlyRate > 0) {
        $loanAmount = $maxMonthlyPayment * ((pow(1 + $monthlyRate, $numPayments) - 1) / ($monthlyRate * pow(1 + $monthlyRate, $numPayments)));
    } else {
        $loanAmount = $maxMonthlyPayment * $numPayments;
    }
    
    // Add down payment to get total affordable price
    $affordablePrice = $loanAmount + $downPayment;
    $monthlyPayment = $maxMonthlyPayment;
    
    // Get recommendations
    $recommendations = getRecommendedTowns($affordablePrice, 5);
    $affordableProperties = getAffordableProperties($affordablePrice, 10);
    
    $results = true;
}

?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold"><i class="fas fa-calculator"></i> HDB Affordability Calculator</h1>
        <p class="lead text-muted">Calculate how much HDB flat you can afford based on your income</p>
    </div>

    <!-- Calculator Form -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-dollar-sign"></i> Enter Your Financial Details</h5>
                </div>
                <div class="card-body p-4">
                    <form method="GET" action="" class="needs-validation">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Monthly Gross Income <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control form-control-lg" name="income" 
                                           value="<?php echo htmlspecialchars($monthlyIncome); ?>" 
                                           placeholder="5000" required min="1000" step="100">
                                </div>
                                <small class="form-text text-muted">Your gross monthly salary before deductions</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Down Payment</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control form-control-lg" name="down_payment" 
                                           value="<?php echo htmlspecialchars($downPayment); ?>" 
                                           placeholder="0" min="0" step="1000">
                                </div>
                                <small class="form-text text-muted">Available cash/CPF for down payment</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Loan Tenure (Years)</label>
                                <select class="form-select form-select-lg" name="loan_tenure">
                                    <option value="15" <?php echo ($loanTenure == 15) ? 'selected' : ''; ?>>15 years</option>
                                    <option value="20" <?php echo ($loanTenure == 20) ? 'selected' : ''; ?>>20 years</option>
                                    <option value="25" <?php echo ($loanTenure == 25) ? 'selected' : ''; ?>>25 years</option>
                                    <option value="30" <?php echo ($loanTenure == 30) ? 'selected' : ''; ?>>30 years</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Interest Rate (%)</label>
                                <input type="number" class="form-control form-control-lg" name="interest_rate" 
                                       value="<?php echo htmlspecialchars($interestRate); ?>" 
                                       step="0.1" min="0.1" max="10">
                                <small class="form-text text-muted">Current HDB loan: ~2.6%</small>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-calculator"></i> Calculate Affordability
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if ($results): ?>
    <!-- Results Section -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card text-center shadow-sm border-success border-3">
                <div class="card-body p-4">
                    <div class="text-success mb-3"><i class="fas fa-home fa-3x"></i></div>
                    <h6 class="text-muted mb-2">You Can Afford Up To</h6>
                    <h2 class="text-success fw-bold"><?php echo formatPrice($affordablePrice); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm border-info border-3">
                <div class="card-body p-4">
                    <div class="text-info mb-3"><i class="fas fa-credit-card fa-3x"></i></div>
                    <h6 class="text-muted mb-2">Monthly Payment</h6>
                    <h2 class="text-info fw-bold"><?php echo formatPrice($monthlyPayment); ?></h2>
                    <small class="text-muted">(30% of your income)</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm border-primary border-3">
                <div class="card-body p-4">
                    <div class="text-primary mb-3"><i class="fas fa-percent fa-3x"></i></div>
                    <h6 class="text-muted mb-2">Loan Amount</h6>
                    <h2 class="text-primary fw-bold"><?php echo formatPrice($affordablePrice - $downPayment); ?></h2>
                    <small class="text-muted">Over <?php echo $loanTenure; ?> years @ <?php echo $interestRate; ?>%</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommended Towns -->
    <?php if (!empty($recommendations)): ?>
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-map-marked-alt"></i> Recommended Towns Within Your Budget</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Town</th>
                            <th>Available Units</th>
                            <th>Average Price</th>
                            <th>Price Range</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recommendations as $town): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($town['town_name']); ?></strong></td>
                            <td><span class="badge bg-success"><?php echo number_format($town['available_units']); ?> units</span></td>
                            <td><?php echo formatPrice($town['avg_price']); ?></td>
                            <td><?php echo formatPrice($town['min_price']) . ' - ' . formatPrice($town['max_price']); ?></td>
                            <td>
                                <a href="search.php?town=<?php echo urlencode($town['town_name']); ?>&max_price=<?php echo $affordablePrice; ?>" 
                                   class="btn btn-sm btn-outline-primary">View Properties</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Affordable Properties -->
    <?php if (!empty($affordableProperties)): ?>
    <h3 class="mb-4"><i class="fas fa-building"></i> Sample Properties Within Your Budget</h3>
    <div class="row g-4">
        <?php foreach (array_slice($affordableProperties, 0, 6) as $property): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="badge bg-primary"><?php echo htmlspecialchars($property['flat_type']); ?></span>
                        <span class="badge bg-success"><?php echo htmlspecialchars($property['town_name']); ?></span>
                    </div>
                    <h5>Block <?php echo htmlspecialchars($property['block']); ?></h5>
                    <p class="text-muted mb-2"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['street_name']); ?></p>
                    <div class="mb-3">
                        <small class="text-muted d-block"><i class="fas fa-ruler-combined"></i> <?php echo $property['floor_area_sqm']; ?> sqm</small>
                        <small class="text-muted d-block"><i class="fas fa-building"></i> <?php echo htmlspecialchars($property['storey_range']); ?></small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="text-success mb-0"><?php echo formatPrice($property['resale_price']); ?></h4>
                        <a href="property-detail.php?id=<?php echo $property['resale_id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php endif; ?>

    <!-- Information Box -->
    <div class="alert alert-info mt-5">
        <h5><i class="fas fa-info-circle"></i> How This Calculator Works</h5>
        <ul class="mb-0">
            <li><strong>30% Rule:</strong> Your monthly mortgage payment should not exceed 30% of your gross income</li>
            <li><strong>Loan Calculation:</strong> Uses standard mortgage formula with specified interest rate and tenure</li>
            <li><strong>Down Payment:</strong> Typically 10-25% of property price (can be paid with CPF or cash)</li>
            <li><strong>Interest Rate:</strong> Current HDB loan rate is around 2.6% per annum</li>
        </ul>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
