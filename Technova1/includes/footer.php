    </main>
    <!-- Page Content End -->

    <!-- Footer -->
    <footer class="bg-dark text-light mt-5 py-5">
        <div class="container">
            <div class="row g-4">
                <!-- About Section -->
                <div class="col-lg-3 col-md-6">
                    <div class="mb-3">
                        <a class="text-light d-flex align-items-center text-decoration-none" href="<?php echo SITE_URL; ?>">
                            <svg class="technova-logo" viewBox="0 0 100 40" width="30" height="12" style="margin-right: 8px;">
                                <rect x="5" y="8" width="8" height="24" fill="#FF6B35" rx="1"/>
                                <rect x="16" y="5" width="8" height="27" fill="#0066CC" rx="1"/>
                                <rect x="27" y="12" width="8" height="20" fill="#FF6B35" rx="1"/>
                                <circle cx="40" cy="22" r="7" fill="none" stroke="#0066CC" stroke-width="2"/>
                                <path d="M 50 12 L 55 32 L 60 22 L 65 32 L 70 12" stroke="#FF6B35" stroke-width="2" fill="none" stroke-linecap="round"/>
                            </svg>
                            <strong><?php echo SITE_NAME; ?></strong>
                        </a>
                    </div>
                    <p class="text-muted small">Your premium destination for latest electronics and tech gadgets.</p>
                    <div class="d-flex gap-2">
                        <a href="#" class="text-light"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="mb-3">Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li><a href="<?php echo SITE_URL; ?>" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/products.php" class="text-light text-decoration-none">Products</a></li>
                        <li><a href="#" class="text-light text-decoration-none">About Us</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Contact</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Blog</a></li>
                    </ul>
                </div>
                
                <!-- Customer Service -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="mb-3">Customer Service</h6>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-light text-decoration-none">Shipping Info</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Returns & Exchanges</a></li>
                        <li><a href="#" class="text-light text-decoration-none">FAQ</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Privacy Policy</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Terms & Conditions</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="mb-3">Get in Touch</h6>
                    <p class="text-muted small">
                        <i class="fas fa-phone"></i> +1 (800) 123-4567<br>
                        <i class="fas fa-envelope"></i> support@technova.com<br>
                        <i class="fas fa-map-marker-alt"></i> 123 Tech Street, Silicon Valley
                    </p>
                    <p class="text-muted small mt-3">
                        <strong>Business Hours:</strong><br>
                        Mon - Fri: 9:00 AM - 6:00 PM<br>
                        Sat - Sun: Closed
                    </p>
                </div>
            </div>
            
            <hr class="bg-secondary">
            
            <!-- Bottom Footer -->
            <div class="row">
                <div class="col-md-6">
                    <p class="text-muted small mb-0">
                        &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted small mb-0">
                        Secured by <i class="fas fa-lock"></i> 256-bit SSL Encryption
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Font Awesome JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <!-- jQuery (Optional, for AJAX) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Technova JS -->
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    
    <?php if (isset($additional_js)) echo $additional_js; ?>
</body>
</html>
