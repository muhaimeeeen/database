<?php
require_once '../includes/db-config.php';
require_once '../includes/functions.php';

$page_title = 'About Us';
?>

<?php include '../includes/header.php'; ?>

<div class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4">About Property Hub</h1>
        <p class="lead">Your Trusted Real Estate Partner Since 2020</p>
    </div>
</div>

<div class="container my-5">
    <div class="row mb-5">
        <div class="col-md-6">
            <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800" 
                 class="img-fluid rounded shadow" alt="About Us">
        </div>
        <div class="col-md-6">
            <h2 class="mb-4">Who We Are</h2>
            <p class="text-muted">
                Property Hub is a leading real estate platform dedicated to helping individuals and families 
                find their dream properties. With years of experience in the industry, we have built a 
                reputation for excellence, integrity, and customer satisfaction.
            </p>
            <p class="text-muted">
                Our comprehensive database features thousands of properties ranging from cozy apartments 
                to luxurious villas. Whether you're looking to buy, rent, or invest, we provide the tools 
                and expertise to make your property search seamless and successful.
            </p>
            <p class="text-muted">
                We believe that finding the right property should be an exciting journey, not a stressful 
                ordeal. That's why we've invested in cutting-edge technology and assembled a team of 
                dedicated professionals to support you every step of the way.
            </p>
        </div>
    </div>

    <div class="bg-light p-5 rounded mb-5">
        <div class="row text-center">
            <div class="col-md-3 mb-3">
                <h2 class="text-primary display-4">1000+</h2>
                <p class="text-muted">Properties Listed</p>
            </div>
            <div class="col-md-3 mb-3">
                <h2 class="text-primary display-4">500+</h2>
                <p class="text-muted">Happy Clients</p>
            </div>
            <div class="col-md-3 mb-3">
                <h2 class="text-primary display-4">50+</h2>
                <p class="text-muted">Expert Agents</p>
            </div>
            <div class="col-md-3 mb-3">
                <h2 class="text-primary display-4">5+</h2>
                <p class="text-muted">Years Experience</p>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2>Our Mission & Vision</h2>
        </div>
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        <i class="fas fa-bullseye fa-3x text-primary"></i>
                    </div>
                    <h4 class="text-center">Our Mission</h4>
                    <p class="text-muted">
                        To revolutionize the real estate industry by providing innovative, transparent, 
                        and customer-centric property solutions. We strive to make property transactions 
                        simple, secure, and accessible for everyone.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        <i class="fas fa-eye fa-3x text-primary"></i>
                    </div>
                    <h4 class="text-center">Our Vision</h4>
                    <p class="text-muted">
                        To become the most trusted and preferred real estate platform in the region, 
                        known for our exceptional service, comprehensive property listings, and commitment 
                        to helping people find their perfect home.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2>Why Choose Us?</h2>
        </div>
        <div class="col-md-4 mb-4">
            <div class="text-center">
                <div class="mb-3">
                    <i class="fas fa-shield-alt fa-3x text-primary"></i>
                </div>
                <h5>Verified Listings</h5>
                <p class="text-muted">
                    All properties are thoroughly verified to ensure accuracy and reliability. 
                    No fake or misleading listings.
                </p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="text-center">
                <div class="mb-3">
                    <i class="fas fa-users fa-3x text-primary"></i>
                </div>
                <h5>Expert Guidance</h5>
                <p class="text-muted">
                    Our experienced team provides personalized assistance throughout your 
                    property search and transaction process.
                </p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="text-center">
                <div class="mb-3">
                    <i class="fas fa-chart-line fa-3x text-primary"></i>
                </div>
                <h5>Market Insights</h5>
                <p class="text-muted">
                    Access to comprehensive market data and trends to help you make 
                    informed decisions about your property investment.
                </p>
            </div>
        </div>
    </div>

    <div class="card bg-primary text-white shadow-sm">
        <div class="card-body p-5 text-center">
            <h3 class="mb-4">Ready to Find Your Dream Property?</h3>
            <p class="lead mb-4">
                Start exploring our extensive collection of properties today and let us help you 
                find the perfect match for your needs and budget.
            </p>
            <a href="properties.php" class="btn btn-light btn-lg me-3">
                <i class="fas fa-search"></i> Browse Properties
            </a>
            <a href="contact.php" class="btn btn-outline-light btn-lg">
                <i class="fas fa-envelope"></i> Contact Us
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
