<?php
require_once '../../includes/db-config.php';
require_once '../../includes/functions.php';

$page_title = 'Add HDB Transaction';
$is_admin = true;

$towns = getTowns();
$flatTypes = getFlatTypes();
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'town_id' => $_POST['town_id'] ?? '',
        'block' => $_POST['block'] ?? '',
        'street_name' => $_POST['street_name'] ?? '',
        'flat_type_id' => $_POST['flat_type_id'] ?? '',
        'flat_model' => $_POST['flat_model'] ?? '',
        'storey_range' => $_POST['storey_range'] ?? '',
        'floor_area_sqm' => $_POST['floor_area_sqm'] ?? '',
        'lease_commence_year' => $_POST['lease_commence_year'] ?? '',
        'remaining_lease' => $_POST['remaining_lease'] ?? '',
        'resale_price' => $_POST['resale_price'] ?? '',
        'month' => $_POST['month'] ?? '',
    ];
    
    $newId = addTransaction($data);
    
    if ($newId) {
        $success_message = 'HDB transaction successfully added with ID: ' . $newId . '. ' .
                          'Note: This is stored in session for demo purposes. ' .
                          'For permanent storage, connect to MySQL database.';
        header('Location: index.php?msg=added');
        exit;
    } else {
        $error_message = 'Failed to add transaction. Please check all fields.';
    }
}
?>

<?php include '../../includes/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-plus-circle"></i> Add New HDB Resale Transaction</h1>
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php if ($success_message): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
    <div class="alert alert-warning alert-dismissible fade show">
        <i class="fas fa-exclamation-triangle"></i> <?php echo $error_message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">HDB Transaction Information</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <h5 class="mb-3">Location Details</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Town <span class="text-danger">*</span></label>
                        <select name="town_id" class="form-select" required>
                            <option value="">Select Town</option>
                            <?php foreach ($towns as $town): ?>
                            <option value="<?php echo $town['town_id']; ?>"><?php echo $town['town_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Block <span class="text-danger">*</span></label>
                        <input type="text" name="block" class="form-control" maxlength="10" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Street Name <span class="text-danger">*</span></label>
                        <input type="text" name="street_name" class="form-control" maxlength="100" required>
                    </div>
                </div>

                <hr>
                <h5 class="mb-3">Flat Specifications</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Flat Type <span class="text-danger">*</span></label>
                        <select name="flat_type_id" class="form-select" required>
                            <option value="">Select Flat Type</option>
                            <?php foreach ($flatTypes as $type): ?>
                            <option value="<?php echo $type['flat_type_id']; ?>"><?php echo $type['flat_type']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Flat Model <span class="text-danger">*</span></label>
                        <input type="text" name="flat_model" class="form-control" maxlength="100" required>
                        <small class="text-muted">e.g., Improved, Model A, New Generation, Maisonette</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Storey Range <span class="text-danger">*</span></label>
                        <input type="text" name="storey_range" class="form-control" maxlength="20" required>
                        <small class="text-muted">e.g., 01 TO 03, 10 TO 12</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Floor Area (sqm) <span class="text-danger">*</span></label>
                        <input type="number" name="floor_area_sqm" class="form-control" step="0.01" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Lease Commence Year <span class="text-danger">*</span></label>
                        <input type="number" name="lease_commence_year" class="form-control" min="1960" max="2025" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Remaining Lease <span class="text-danger">*</span></label>
                        <input type="text" name="remaining_lease" class="form-control" maxlength="50" required>
                        <small class="text-muted">e.g., 60 years 07 months</small>
                    </div>
                </div>

                <hr>
                <h5 class="mb-3">Transaction Details</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Resale Price ($) <span class="text-danger">*</span></label>
                        <input type="number" name="resale_price" class="form-control" step="0.01" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Transaction Month <span class="text-danger">*</span></label>
                        <input type="text" name="month" class="form-control" maxlength="7" required placeholder="YYYY-MM">
                        <small class="text-muted">Format: YYYY-MM (e.g., 2017-01)</small>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Transaction
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
