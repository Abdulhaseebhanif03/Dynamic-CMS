/**
 * Ecommerce Starter Theme
 * Main JavaScript
 * Version: 1.0.0
 */

(function() {
    'use strict';

    // DOM Ready
    document.addEventListener('DOMContentLoaded', function() {
        initProductTabs();
        initCountdown();
        initQuickView();
        initWishlist();
        initNewsletterForm();
        initSmoothScroll();
        initLazyLoading();
        initAnimations();
    });

    /**
     * Product Tab Filtering
     */
    function initProductTabs() {
        const tabBtns = document.querySelectorAll('.product-tabs .tab-btn');
        const products = document.querySelectorAll('.product-item');

        if (!tabBtns.length) return;

        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Update active tab
                tabBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filter = this.dataset.filter;

                // Filter products with animation
                products.forEach(product => {
                    const category = product.dataset.category;

                    if (filter === 'all' || category === filter) {
                        product.style.display = '';
                        product.style.opacity = '0';
                        setTimeout(() => {
                            product.style.opacity = '1';
                        }, 50);
                    } else {
                        product.style.opacity = '0';
                        setTimeout(() => {
                            product.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
    }

    /**
     * Countdown Timer
     */
    function initCountdown() {
        const countdown = document.querySelector('.deal-countdown');
        if (!countdown) return;

        const endDate = new Date(countdown.dataset.end).getTime();

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = endDate - now;

            if (distance < 0) {
                countdown.innerHTML = '<div class="countdown-expired">Deal Expired!</div>';
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            const daysEl = document.getElementById('days');
            const hoursEl = document.getElementById('hours');
            const minutesEl = document.getElementById('minutes');
            const secondsEl = document.getElementById('seconds');

            if (daysEl) daysEl.textContent = days.toString().padStart(2, '0');
            if (hoursEl) hoursEl.textContent = hours.toString().padStart(2, '0');
            if (minutesEl) minutesEl.textContent = minutes.toString().padStart(2, '0');
            if (secondsEl) secondsEl.textContent = seconds.toString().padStart(2, '0');
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    }

    /**
     * Quick View Modal
     */
    function initQuickView() {
        const quickViewBtns = document.querySelectorAll('.quick-view');

        quickViewBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const productCard = this.closest('.product-card');
                const productData = {
                    name: productCard.querySelector('.product-name')?.textContent,
                    image: productCard.querySelector('.product-image img')?.src,
                    price: productCard.querySelector('.current-price')?.textContent,
                    category: productCard.querySelector('.product-category')?.textContent
                };

                // Create and show modal (can be customized)
                showQuickViewModal(productData);
            });
        });
    }

    function showQuickViewModal(data) {
        // Simple alert for demo - replace with actual modal implementation
        console.log('Quick View:', data);
        alert(`Quick View: ${data.name || 'Product'}`);
    }

    /**
     * Wishlist Functionality
     */
    function initWishlist() {
        const wishlistBtns = document.querySelectorAll('.wishlist');

        wishlistBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                this.classList.toggle('active');

                const icon = this.querySelector('i');
                if (this.classList.contains('active')) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    showNotification('Added to wishlist!');
                } else {
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    showNotification('Removed from wishlist');
                }
            });
        });
    }

    /**
     * Newsletter Form
     */
    function initNewsletterForm() {
        const forms = document.querySelectorAll('.newsletter-form');

        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const email = this.querySelector('input[type="email"]').value;
                const btn = this.querySelector('button[type="submit"]');
                const originalText = btn.innerHTML;

                // Validate email
                if (!isValidEmail(email)) {
                    showNotification('Please enter a valid email address', 'error');
                    return;
                }

                // Show loading state
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';
                btn.disabled = true;

                // Simulate API call
                setTimeout(() => {
                    btn.innerHTML = '<i class="fas fa-check"></i> Subscribed!';
                    showNotification('Thank you for subscribing!', 'success');

                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                        this.reset();
                    }, 2000);
                }, 1500);
            });
        });
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    /**
     * Smooth Scroll
     */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    /**
     * Lazy Loading Images
     */
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const lazyImages = document.querySelectorAll('img[loading="lazy"]');

            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src || img.src;
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            });

            lazyImages.forEach(img => imageObserver.observe(img));
        }
    }

    /**
     * Scroll Animations
     */
    function initAnimations() {
        if ('IntersectionObserver' in window) {
            const animatedElements = document.querySelectorAll('[data-animate]');

            const animationObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const animation = entry.target.dataset.animate;
                        entry.target.classList.add('animate-' + animation);
                        entry.target.style.opacity = '1';
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            animatedElements.forEach(el => {
                el.style.opacity = '0';
                animationObserver.observe(el);
            });
        }
    }

    /**
     * Show Notification Toast
     */
    function showNotification(message, type = 'info') {
        // Remove existing notifications
        const existing = document.querySelector('.theme-notification');
        if (existing) existing.remove();

        const notification = document.createElement('div');
        notification.className = `theme-notification ${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
            <span>${message}</span>
        `;

        // Styles
        Object.assign(notification.style, {
            position: 'fixed',
            bottom: '20px',
            right: '20px',
            background: type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#2563eb',
            color: 'white',
            padding: '15px 25px',
            borderRadius: '10px',
            boxShadow: '0 10px 30px rgba(0,0,0,0.2)',
            display: 'flex',
            alignItems: 'center',
            gap: '10px',
            zIndex: '9999',
            animation: 'slideInRight 0.3s ease'
        });

        document.body.appendChild(notification);

        // Auto remove
        setTimeout(() => {
            notification.style.animation = 'fadeOut 0.3s ease forwards';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Add CSS for notifications
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeOut {
            to { opacity: 0; transform: translateX(20px); }
        }
    `;
    document.head.appendChild(style);

    // Export for external use
    window.EcommerceTheme = {
        showNotification,
        initProductTabs,
        initCountdown
    };

})();
