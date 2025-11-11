<?php
require_once '../includes/db-config.php';
require_once '../includes/functions.php';

$page_title = 'Contact Us';
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $message = sanitizeInput($_POST['message']);
    $property_id = isset($_POST['property_id']) ? (int)$_POST['property_id'] : null;
    
    if (empty($name) || empty($email) || empty($message)) {
        $error_message = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        $inquiry_data = [
            'property_id' => $property_id,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'message' => $message
        ];
        
        if (saveInquiry($inquiry_data)) {
            $success_message = 'Thank you for your inquiry! We will get back to you soon.';
            $_POST = [];
        } else {
            $error_message = 'Sorry, there was an error sending your message. Please try again.';
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4">Contact Us</h1>
        <p class="lead">We'd love to hear from you. Get in touch with us today!</p>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Send us a Message</h4>
                </div>
                <div class="card-body p-4">
                    <?php if ($success_message): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <?php if ($error_message): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <?php if (isset($_POST['property_title'])): ?>
                        <div class="alert alert-info">
                            <strong>Inquiry regarding:</strong> <?php echo htmlspecialchars($_POST['property_title']); ?>
                            <input type="hidden" name="property_id" value="<?php echo $_POST['property_id']; ?>">
                            <input type="hidden" name="property_title" value="<?php echo htmlspecialchars($_POST['property_title']); ?>">
                        </div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Your Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" 
                                       value="<?php echo $_POST['name'] ?? ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo $_POST['email'] ?? ''; ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" 
                                   value="<?php echo $_POST['phone'] ?? ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="6" required><?php echo $_POST['message'] ?? ''; ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Contact Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6><i class="fas fa-map-marker-alt text-primary"></i> Address</h6>
                        <p class="text-muted mb-0">123 Property Street<br>Singapore 123456</p>
                    </div>
                    <div class="mb-4">
                        <h6><i class="fas fa-phone text-primary"></i> Phone</h6>
                        <p class="text-muted mb-0">+65 1234 5678</p>
                    </div>
                    <div class="mb-4">
                        <h6><i class="fas fa-envelope text-primary"></i> Email</h6>
                        <p class="text-muted mb-0">info@propertyhub.com</p>
                    </div>
                    <div>
                        <h6><i class="fas fa-clock text-primary"></i> Business Hours</h6>
                        <p class="text-muted mb-0">
                            Monday - Friday: 9:00 AM - 6:00 PM<br>
                            Saturday: 10:00 AM - 4:00 PM<br>
                            Sunday: Closed
                        </p>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Follow Us</h5>
                </div>
                <div class="card-body text-center">
                    <a href="#" class="btn btn-outline-primary btn-sm me-2 mb-2">
                        <i class="fab fa-facebook fa-lg"></i>
                    </a>
                    <a href="#" class="btn btn-outline-primary btn-sm me-2 mb-2">
                        <i class="fab fa-twitter fa-lg"></i>
                    </a>
                    <a href="#" class="btn btn-outline-primary btn-sm me-2 mb-2">
                        <i class="fab fa-instagram fa-lg"></i>
                    </a>
                    <a href="#" class="btn btn-outline-primary btn-sm mb-2">
                        <i class="fab fa-linkedin fa-lg"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
