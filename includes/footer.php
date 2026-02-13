<!-- Professional Footer -->
<footer class="professional-footer">
    <div class="container">
        <div class="footer-main">
            <!-- Brand Column -->
            <div class="footer-brand">
                <a href="<?php echo $base_url; ?>index.php" class="footer-logo">
                    <div class="logo-box"><i class="fas fa-cut"></i></div>
                    <span>SewingPattern.Studio</span>
                </a>
                <p class="footer-tagline">Professional digital sewing patterns with instant PDF download. Designed by
                    experts for sewists of all skill levels.</p>
                <div class="footer-social">
                    <a href="#" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                    <a href="#" class="social-icon" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Shop Column -->
            <div class="footer-column">
                <h4 class="footer-title">Shop Patterns</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo $base_url; ?>shop-all.php"><i class="fas fa-chevron-right"></i> Patterns</a>
                    </li>
                    <li><a href="<?php echo $base_url; ?>bundles.php"><i class="fas fa-chevron-right"></i> Bundle</a>
                    </li>
                    <li><a href="<?php echo $base_url; ?>sewing-guide.php"><i class="fas fa-chevron-right"></i> Sewing
                            Guide</a></li>
                    <li><a href="<?php echo $base_url; ?>about.php"><i class="fas fa-chevron-right"></i> About Us</a>
                    </li>
                </ul>
            </div>

            <!-- Quick Links Column -->
            <div class="footer-column">
                <h4 class="footer-title">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo $base_url; ?>shop-all.php?sort=newest"><i class="fas fa-chevron-right"></i>
                            New Arrivals</a></li>
                    <li><a href="<?php echo $base_url; ?>shop-all.php?level=BEGINNER"><i
                                class="fas fa-chevron-right"></i> Beginner Friendly</a></li>
                    <li><a href="<?php echo $base_url; ?>shop-all.php?featured=1"><i class="fas fa-chevron-right"></i>
                            Featured Patterns</a></li>
                    <li><a href="<?php echo $base_url; ?>shop-all.php?discount=1"><i class="fas fa-chevron-right"></i>
                            Sale Items</a></li>
                    <li><a href="<?php echo $base_url; ?>pages/wishlist.php"><i class="fas fa-chevron-right"></i> My
                            Wishlist</a></li>
                </ul>
            </div>

            <!-- Support Column -->
            <div class="footer-column">
                <h4 class="footer-title">Customer Support</h4>
                <ul class="footer-links">
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Help Center</a></li>
                    <li><a href="<?php echo $base_url; ?>contact.php"><i class="fas fa-chevron-right"></i> Contact
                            Us</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Shipping Info</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Returns Policy</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Size Guide</a></li>
                </ul>
            </div>

            <!-- Legal Column -->
            <div class="footer-column">
                <h4 class="footer-title">Legal</h4>
                <ul class="footer-links">
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Privacy Policy</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Terms of Service</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Cookie Policy</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Refund Policy</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Licensing</a></li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <p class="footer-copyright">© 2024 SewingPattern.Studio. All rights reserved.</p>
                <div class="footer-payment">
                    <span class="payment-text">We Accept:</span>
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-amex"></i>
                    <i class="fab fa-cc-paypal"></i>
                </div>
            </div>
        </div>
    </div>
</footer>

<script type="module" src="<?php echo $base_url; ?>js/main.js"></script>
<script>
    // Global function to update cart and wishlist counts in navbar
    function updateNavbarCounts() {
        // Cart Count
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const cartCount = cart.reduce((sum, item) => sum + item.quantity, 0);
        const cartBadge = document.getElementById('nav-cart-count');
        if (cartBadge) cartBadge.textContent = cartCount;

        // Wishlist Count
        const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
        const wishlistCount = wishlist.length;
        const wishlistBadge = document.getElementById('nav-wishlist-count');
        if (wishlistBadge) wishlistBadge.textContent = wishlistCount;
    }

    // Run on every page load
    document.addEventListener('DOMContentLoaded', updateNavbarCounts);

    // Listen for storage changes
    window.addEventListener('storage', updateNavbarCounts);
</script>
</body>

</html>