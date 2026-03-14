<?php
require_once __DIR__ . '/includes/products-data.php';
require_once __DIR__ . '/includes/header.php';

// Sample cart items for demo
$cart_items = [];
?>

    <div class="page-content pb-dock">
        <div class="container" style="padding-top: 2rem;">
            <h1 class="page-title">Panier</h1>
            
            <?php if (empty($cart_items)): ?>
            <div class="cart-empty">
                <div class="cart-empty-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                </div>
                <h2 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 0.5rem;">Votre panier est vide</h2>
                <p style="color: var(--gray-500); margin-bottom: 2rem;">Vous n'avez pas encore ajouté de produits.</p>
                <a href="/shop.php" style="display: inline-block; background: var(--black); color: var(--white); padding: 1rem 2rem; border-radius: var(--radius-full); font-weight: 600; transition: var(--transition);">
                    Commencer vos achats
                </a>
            </div>
            <?php else: ?>
            <div style="display: grid; grid-template-columns: 1fr; gap: 2rem; margin-top: 2rem;">
                <div>
                    <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                        </div>
                        <div class="cart-item-info">
                            <h3 class="cart-item-name"><?php echo $item['name']; ?></h3>
                            <p class="cart-item-price"><?php echo formatPrice($item['price']); ?></p>
                            <div class="quantity-controls">
                                <button class="qty-btn">-</button>
                                <span class="qty-value"><?php echo $item['quantity']; ?></span>
                                <button class="qty-btn">+</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
