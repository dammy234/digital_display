/**
 * Digital Frame Store - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Mobile Menu Toggle
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const mainNav = document.querySelector('.main-nav');
    
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('active');
        });
    }
    
    // Cart Management
    class Cart {
        constructor() {
            this.items = this.getItems();
            this.updateCount();
        }
        
        getItems() {
            const items = localStorage.getItem('dfs_cart');
            return items ? JSON.parse(items) : [];
        }
        
        saveItems() {
            localStorage.setItem('dfs_cart', JSON.stringify(this.items));
            this.updateCount();
        }
        
        add(productId, quantity = 1) {
            const existingItem = this.items.find(item => item.product_id === productId);
            
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                this.items.push({ product_id: productId, quantity: quantity });
            }
            
            this.saveItems();
            this.showNotification('Added to cart!', 'success');
        }
        
        remove(productId) {
            this.items = this.items.filter(item => item.product_id !== productId);
            this.saveItems();
        }
        
        update(productId, quantity) {
            const item = this.items.find(item => item.product_id === productId);
            if (item) {
                item.quantity = quantity;
                if (quantity <= 0) {
                    this.remove(productId);
                } else {
                    this.saveItems();
                }
            }
        }
        
        getCount() {
            return this.items.reduce((total, item) => total + item.quantity, 0);
        }
        
        updateCount() {
            const countElement = document.querySelector('.cart-count');
            if (countElement) {
                countElement.textContent = this.getCount();
            }
        }
        
        showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => notification.classList.add('show'), 10);
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    }
    
    // Initialize cart
    window.cart = new Cart();
    
    // Smooth Scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });
    
    // Form Validation
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
    
    // Image Lazy Loading
    const images = document.querySelectorAll('img[loading="lazy"]');
    if ('loading' in HTMLImageElement.prototype) {
        images.forEach(img => {
            img.src = img.dataset.src || img.src;
        });
    } else {
        // Fallback for browsers that don't support lazy loading
        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js';
        document.body.appendChild(script);
    }
    
    // Product Quick View
    const quickViewButtons = document.querySelectorAll('[data-quick-view]');
    quickViewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.quickView;
            // Implement quick view modal
            console.log('Quick view product:', productId);
        });
    });
    
    // Search Functionality
    const searchForm = document.querySelector('.search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const query = this.querySelector('input[type="search"]').value;
            if (query.trim()) {
                window.location.href = `/products?search=${encodeURIComponent(query)}`;
            }
        });
    }
    
    // Newsletter Subscription
    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;
            
            fetch('/api/newsletter/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ email: email })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.cart.showNotification('Thanks for subscribing!', 'success');
                    newsletterForm.reset();
                } else {
                    window.cart.showNotification(data.message || 'Subscription failed', 'error');
                }
            })
            .catch(error => {
                window.cart.showNotification('Subscription failed', 'error');
            });
        });
    }
    
    // Add to Cart Buttons
    const addToCartButtons = document.querySelectorAll('.btn-add-to-cart');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!button.dataset.productId) return;
            
            const productId = parseInt(button.dataset.productId);
            const quantity = 1;
            
            window.cart.add(productId, quantity);
        });
    });
    
    // Scroll to Top Button
    const scrollToTop = document.createElement('button');
    scrollToTop.className = 'scroll-to-top';
    scrollToTop.innerHTML = '<i class="fas fa-arrow-up"></i>';
    scrollToTop.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: var(--color-primary);
        color: white;
        border: none;
        cursor: pointer;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 999;
    `;
    document.body.appendChild(scrollToTop);
    
    window.addEventListener('scroll', function() {
        scrollToTop.style.opacity = window.scrollY > 300 ? '1' : '0';
    });
    
    scrollToTop.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    
    // Add styles for scroll to top button
    const style = document.createElement('style');
    style.textContent = `
        .scroll-to-top:hover {
            background-color: var(--color-primary-dark);
        }
    `;
    document.head.appendChild(style);
    
    // Analytics Tracking (if enabled)
    if (typeof window.gtag === 'function') {
        // Track page views
        gtag('event', 'page_view', {
            page_path: window.location.pathname
        });
    }
    
    // Exit Intent Popup (optional)
    let exitIntentShown = false;
    document.addEventListener('mouseleave', function(e) {
        if (e.clientY < 0 && !exitIntentShown) {
            exitIntentShown = true;
            // Show exit intent popup
            console.log('Exit intent detected');
        }
    });
    
});

// Utility Functions
window.utils = {
    formatPrice: function(price, currency = 'CAD') {
        return new Intl.NumberFormat('en-CA', {
            style: 'currency',
            currency: currency
        }).format(price);
    },
    
    debounce: function(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },
    
    slugify: function(text) {
        return text
            .toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
};
