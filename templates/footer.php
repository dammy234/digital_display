    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>Shop</h4>
                    <ul>
                        <li><a href="/products">All Products</a></li>
                        <li><a href="/products?cat=wifi">WiFi Frames</a></li>
                        <li><a href="/products?cat=premium">Premium Frames</a></li>
                        <li><a href="/products?cat=accessories">Accessories</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="/pages/contact-us">Contact Us</a></li>
                        <li><a href="/pages/shipping-policy">Shipping</a></li>
                        <li><a href="/pages/return-policy">Returns</a></li>
                        <li><a href="/pages/faq">FAQ</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="/pages/about-us">About Us</a></li>
                        <li><a href="/pages/privacy-policy">Privacy</a></li>
                        <li><a href="/pages/terms-of-service">Terms</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Newsletter</h4>
                    <p>Subscribe for exclusive offers</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email" required>
                        <button type="submit">Subscribe</button>
                    </form>
                    
                    <div class="payment-methods">
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                        <i class="fab fa-cc-amex"></i>
                        <i class="fab fa-cc-paypal"></i>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= defined('SITE_NAME') ? SITE_NAME : 'Digital Frame Store' ?>. All rights reserved.</p>
                <p>Made with ❤️ in Canada</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="/public/js/main.js"></script>
    <script>
        // Cart count update
        function updateCartCount(count) {
            document.querySelector('.cart-count').textContent = count;
        }
        
        // Add to cart function
        function addToCart(productId, quantity = 1) {
            fetch('/api/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ product_id: productId, quantity: quantity })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartCount(data.cart_count);
                    showNotification('Added to cart!', 'success');
                }
            });
        }
        
        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.add('show');
            }, 10);
            
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    </script>
</body>
</html>
