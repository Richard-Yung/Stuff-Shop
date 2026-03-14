<?php
require_once __DIR__ . '/includes/products-data.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = getProductById($id);

if (!$product) {
    header('Location: /shop.php');
    exit;
}

require_once __DIR__ . '/includes/header.php';
?>

    <div class="page-content pb-dock">
        <div class="container" style="padding-top: 2rem; padding-bottom: 4rem;">
            <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
                
                <!-- Product Image -->
                <div style="background: var(--gray-100); border-radius: var(--radius); aspect-ratio: 1; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" style="width: 80%; height: 80%; object-fit: contain;">
                </div>
                
                <!-- Product Info -->
                <div>
                    <p style="color: var(--gray-500); font-size: 0.875rem; margin-bottom: 0.5rem;"><?php echo $product['category_label']; ?></p>
                    <h1 style="font-size: 2rem; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 1rem;"><?php echo $product['name']; ?></h1>
                    <p style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem;"><?php echo formatPrice($product['price']); ?></p>
                    
                    <p style="color: var(--gray-600); line-height: 1.7; margin-bottom: 2rem;">
                        <?php echo $product['description']; ?>
                    </p>
                    
                    <!-- Quantity -->
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">Quantity</label>
                        <div class="quantity-controls">
                            <button class="qty-btn" onclick="updateQuantity(<?php echo $product['id']; ?>, -1)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" x2="19" y1="12" y2="12"/></svg>
                            </button>
                            <span class="qty-value" id="qty-<?php echo $product['id']; ?>">1</span>
                            <button class="qty-btn" onclick="updateQuantity(<?php echo $product['id']; ?>, 1)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div style="display: flex; gap: 1rem;">
                        <button class="btn-cart" style="flex: 1; padding: 1rem 2rem; font-size: 0.9375rem;">Add to Cart</button>
                        <button class="btn-buy" style="flex: 1; padding: 1rem 2rem; font-size: 0.9375rem;">Buy Now</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <section class="recommendations">
            <div class="section-header">
                <h2 class="section-title">You may also like</h2>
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
                <?php 
                $related = array_filter($products, function($p) use ($product) { 
                    return $p['id'] !== $product['id']; 
                });
                $related = array_slice($related, 0, 4);
                foreach ($related as $rec): 
                ?>
                <article class="recommendation-card">
                    <a href="/product.php?id=<?php echo $rec['id']; ?>" class="recommendation-image">
                        <img src="<?php echo $rec['image']; ?>" alt="<?php echo $rec['name']; ?>">
                    </a>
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

    <style>
    @media (min-width: 768px) {
        .page-content .container > div:first-child {
            grid-template-columns: 1fr 1fr !important;
            gap: 4rem !important;
        }
    }
    </style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
