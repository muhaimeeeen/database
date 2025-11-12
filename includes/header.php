<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>HDB Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo isset($is_admin) ? '../' : ''; ?>assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?php echo isset($is_admin) ? '../' : ''; ?>index.php">
                <i class="fas fa-building"></i> HDB Analytics
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (!isset($is_admin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('index.php'); ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('properties.php'); ?>" href="properties.php">Resale Transactions</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownTools" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Tools
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownTools">
                            <li><a class="dropdown-item" href="compare.php">Town Comparison</a></li>
                            <li><a class="dropdown-item" href="price-trends.php">Price Visualization</a></li>
                            <li><a class="dropdown-item" href="affordability-calculator.php">Calculator</a></li>
                            <li><a class="dropdown-item" href="smart-recommendations.php">Smart Recommendations</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="tech-report.php">SQL vs NoSQL Report</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('about.php'); ?>" href="about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('contact.php'); ?>" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/index.php" onclick="return checkAdminPassword();"><i class="fas fa-lock"></i> Admin</a>
                    </li>
                    
                    <script>
                    function checkAdminPassword() {
                        // Create a custom prompt with password field
                        const password = prompt('Enter Password (123):', '');
                        if (password === '123') {
                            return true; // Allow navigation
                        } else if (password !== null) {
                            alert('Incorrect password. Please try again.');
                            return false; // Prevent navigation
                        }
                        return false; // Prevent navigation if cancelled
                    }
                    </script>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('index.php'); ?>" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('add-property.php'); ?>" href="add-property.php">Add Transaction</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php"><i class="fas fa-arrow-left"></i> Back to Site</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
