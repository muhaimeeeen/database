<?php
require_once '../../includes/db-config.php';
require_once '../../includes/functions.php';

$page_title = 'Edit HDB Transaction';
$is_admin = true;

$transaction_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$transaction = getTransactionById($transaction_id);

if (!$transaction) {
    header('Location: index.php');
    exit;
}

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
    
    if (updateTransaction($transaction_id, $data)) {
        $success_message = 'HDB transaction successfully updated. ' .
                          'Note: This is stored in session for demo purposes. ' .
                          'For permanent storage, connect to MySQL database.';
        header('Location: index.php?msg=updated');
        exit;
    } else {
        $error_message = 'Failed to update transaction. Please check all fields.';
    }
}
?>

<?php include '../../includes/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-edit"></i> Edit HDB Resale Transaction</h1>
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
            <h5 class="mb-0">Edit Transaction Information</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="resale_id" value="<?php echo $transaction['resale_id']; ?>">
                
                <h5 class="mb-3">Location Details</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Town <span class="text-danger">*</span></label>
                        <select name="town_id" class="form-select" required>
                            <?php foreach ($towns as $town): ?>
                            <option value="<?php echo $town['town_id']; ?>" 
                                <?php echo ($transaction['town_id'] == $town['town_id']) ? 'selected' : ''; ?>>
                                <?php echo $town['town_name']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Block <span class="text-danger">*</span></label>
                        <input type="text" name="block" class="form-control" maxlength="10" 
                               value="<?php echo htmlspecialchars($transaction['block']); ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Street Name <span class="text-danger">*</span></label>
                        <input type="text" name="street_name" class="form-control" maxlength="100" 
                               value="<?php echo htmlspecialchars($transaction['street_name']); ?>" required>
                    </div>
                </div>

                <hr>
                <h5 class="mb-3">Flat Specifications</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Flat Type <span class="text-danger">*</span></label>
                        <select name="flat_type_id" class="form-select" required>
                            <?php foreach ($flatTypes as $type): ?>
                            <option value="<?php echo $type['flat_type_id']; ?>" 
                                <?php echo ($transaction['flat_type_id'] == $type['flat_type_id']) ? 'selected' : ''; ?>>
                                <?php echo $type['flat_type']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Flat Model <span class="text-danger">*</span></label>
                        <input type="text" name="flat_model" class="form-control" maxlength="100" 
                               value="<?php echo htmlspecialchars($transaction['flat_model']); ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Storey Range <span class="text-danger">*</span></label>
                        <input type="text" name="storey_range" class="form-control" maxlength="20" 
                               value="<?php echo htmlspecialchars($transaction['storey_range']); ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Floor Area (sqm) <span class="text-danger">*</span></label>
                        <input type="number" name="floor_area_sqm" class="form-control" step="0.01" 
                               value="<?php echo $transaction['floor_area_sqm']; ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Lease Commence Year <span class="text-danger">*</span></label>
                        <input type="number" name="lease_commence_year" class="form-control" min="1960" max="2025" 
                               value="<?php echo $transaction['lease_commence_year']; ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Remaining Lease <span class="text-danger">*</span></label>
                        <input type="text" name="remaining_lease" class="form-control" maxlength="50" 
                               value="<?php echo htmlspecialchars($transaction['remaining_lease']); ?>" required>
                    </div>
                </div>

                <hr>
                <h5 class="mb-3">Transaction Details</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Resale Price ($) <span class="text-danger">*</span></label>
                        <input type="number" name="resale_price" class="form-control" step="0.01" 
                               value="<?php echo $transaction['resale_price']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Transaction Month <span class="text-danger">*</span></label>
                        <input type="text" name="month" class="form-control" maxlength="7" 
                               value="<?php echo $transaction['month']; ?>" required placeholder="YYYY-MM">
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Transaction
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
