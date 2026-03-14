<?php
require_once __DIR__ . '/includes/products-data.php';
require_once __DIR__ . '/includes/header.php';
?>

    <div class="page-content pb-dock">
        <div class="container">
            <div style="padding: 2rem 0;">
                <h1 class="page-title">Shop</h1>
                <p class="page-subtitle">Découvrez notre collection de produits premium soigneusement sélectionnés.</p>
            </div>

            <!-- Filters -->
            <section class="filters-section" style="padding-left: 0; padding-right: 0;">
                <div class="filters-wrapper" style="padding-left: 0;">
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
                    <article class="product-card" data-id="<?php echo $product['id']; ?>" data-category="<?php echo $product['category']; ?>">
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
    </div>
<script src="/js/main.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
