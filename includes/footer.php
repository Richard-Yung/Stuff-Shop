    <!-- Footer -->
    <footer class="footer">
        <div class="footer-grid">
            <div>
                <h4 class="footer-title">About</h4>
                <ul class="footer-links">
                    <li><a href="/about.php">Blog</a></li>
                    <li><a href="/about.php">Meet the Team</a></li>
                    <li><a href="/contact.php">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Support</h4>
                <ul class="footer-links">
                    <li><a href="/contact.php">Contact Us</a></li>
                    <li><a href="#">Shipping</a></li>
                    <li><a href="#">Returns</a></li>
                </ul>
            </div>
            <div class="footer-newsletter">
                <h4 class="footer-title">Newsletter</h4>
                <form class="newsletter-form" onsubmit="return false;">
                    <input type="email" class="newsletter-input" placeholder="Enter your email">
                    <button type="submit" class="newsletter-btn">Subscribe</button>
                </form>
            </div>
        </div>
    </footer>

    <!-- Mobile Dock -->
    <nav class="mobile-dock">
        <a href="/index.php" class="dock-item <?php echo $current_page === 'index' ? 'active' : ''; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Accueil</span>
        </a>

        		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <a href="/shop.php" class="dock-item <?php echo $current_page === 'shop' ? 'active' : ''; ?>">
          <i class="fa-solid fa-store" style="font-size: 22px; color: #d1d1d1;"></i>
          <span>Shop</span>
        </a>
        
        <a href="/cart.php" class="dock-item <?php echo $current_page === 'cart' ? 'active' : ''; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
            <span>Panier</span>
        </a>
        <a href="/contact.php" class="dock-item <?php echo $current_page === 'contact' ? 'active' : ''; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>Contact</span>
        </a>
        <a href="/about.php" class="dock-item <?php echo $current_page === 'about' ? 'active' : ''; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
            <span>A Propos</span>
        </a>
    </nav>

    <script src="/js/main.js"></script>
</body>
</html>
