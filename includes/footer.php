    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-building"></i> HDB Analytics</h5>
                    <p>Comprehensive HDB resale transaction data and analytics platform. Explore market trends and insights across Singapore.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo isset($is_admin) ? '../' : ''; ?>index.php" class="text-white-50">Home</a></li>
                        <li><a href="<?php echo isset($is_admin) ? '../' : ''; ?>properties.php" class="text-white-50">Resale Transactions</a></li>
                        <li><a href="<?php echo isset($is_admin) ? '../' : ''; ?>about.php" class="text-white-50">About</a></li>
                        <li><a href="<?php echo isset($is_admin) ? '../' : ''; ?>contact.php" class="text-white-50">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Info</h5>
                    <p class="mb-1"><i class="fas fa-phone"></i> +65 1234 5678</p>
                    <p class="mb-1"><i class="fas fa-envelope"></i> info@hdbanalytics.com</p>
                    <p class="mb-1"><i class="fas fa-map-marker-alt"></i> Singapore</p>
                    <div class="mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin fa-lg"></i></a>
                    </div>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 HDB Analytics. All rights reserved. | INF2003 Database Project</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo isset($is_admin) ? '../' : ''; ?>assets/js/script.js"></script>
</body>
</html>
