<?php
require_once __DIR__ . '/includes/products-data.php';
require_once __DIR__ . '/includes/header.php';
?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg">
            <img src="/images/minimalist_white_wireless_headphones.png" alt="Background">
        </div>
        
        <h1 class="hero-title">Shop</h1>
        
        <div class="hero-search-bar">
            <span class="hero-search-label">Give All You Need</span>
            <div class="hero-search-input">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" id="searchInput" placeholder="Search product...">
            </div>
            <button class="hero-search-btn">Search</button>
        </div>
    </section>

    <!-- Main Content -->
    <main class="pb-dock">
        <div class="container">
            <!-- Filters -->
            <section class="filters-section">
                <div class="filters-wrapper">
                    <?php foreach ($categories as $index => $category): ?>
                    <button class="filter-btn <?php echo $index === 0 ? 'active' : ''; ?>" 
                            data-category="<?php echo $category['slug']; ?>"
                            style="opacity: 0; transform: translateX(-20px);">
                        <?php echo $category['name']; ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Products Grid -->
            <section class="products-section">
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                    <article
  class="product-card"
  data-category="<?php echo htmlspecialchars($product['category'], ENT_QUOTES); ?>"
  data-id="<?php echo htmlspecialchars($product['id'], ENT_QUOTES); ?>"
  data-price="<?php echo htmlspecialchars($product['price'], ENT_QUOTES); ?>"
  data-name="<?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?>"
  data-image="<?php echo htmlspecialchars($product['image'], ENT_QUOTES); ?>"
>
                        <a href="/product.php?id=<?php echo $product['id']; ?>" class="product-image">
                            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                            <button class="product-add-btn" onclick="event.preventDefault(); event.stopPropagation();">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
                            </button>
                        </a>
                        <div class="product-info">
                            <div class="product-header">
                                <div>
                                    <h3 class="product-name"><?php echo $product['name']; ?></h3>
                                    <p class="product-category"><?php echo $product['category_label']; ?></p>
                                </div>
                                <span class="product-price"><?php echo formatPrice($product['price']); ?></span>
                            </div>
                            <div class="product-actions">
                                <button class="btn-cart">Add to cart</button>
                                <button class="btn-buy">Buy Now</button>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>

        <!-- Recommendations -->
        <section class="recommendations">
            <div class="section-header">
                <h2 class="section-title">Explore our recommendations</h2>
                <div class="section-nav">
                    <button class="nav-arrow prev">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button class="nav-arrow next">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
            <div class="recommendations-slider">
                <?php foreach ($recommendations as $rec): ?>
                <article class="recommendation-card" data-id="<?php echo $rec['id']; ?>">
                    <div class="recommendation-image">
                        <img src="<?php echo $rec['image']; ?>" alt="<?php echo $rec['name']; ?>">
                    </div>
                    <div class="recommendation-info">
                        <div>
                            <h3 class="recommendation-name"><?php echo $rec['name']; ?></h3>
                            <p class="recommendation-category"><?php echo $rec['category_label']; ?></p>
                        </div>
                        <span class="recommendation-price"><?php echo formatPrice($rec['price']); ?></span>
                    </div>
                    <div class="recommendation-actions">
                        <button class="btn-cart">Add to Cart</button>
                        <button class="btn-buy">Buy Now</button>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- CTA Banner -->
        <div class="cta-banner">
            <h2 class="cta-title">Ready to Get<br>Our New Stuff?</h2>
            <form class="cta-form" onsubmit="return false;">
                <input type="email" class="cta-input" placeholder="Your Email">
                <button type="submit" class="cta-btn">Subscribe</button>
            </form>
        </div>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
