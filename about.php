<?php
require_once __DIR__ . '/includes/products-data.php';
require_once __DIR__ . '/includes/header.php';
?>

    <div class="page-content pb-dock">
        <div class="container" style="padding-top: 2rem; padding-bottom: 4rem;">
            <h1 class="page-title">À propos</h1>
            <p class="page-subtitle">Découvrez l'histoire de Stuffsus.</p>
            
            <div style="margin-top: 3rem; max-width: 700px;">
                <p style="font-size: 1.125rem; line-height: 1.8; color: var(--gray-600); margin-bottom: 2rem;">
                    Chez <strong style="color: var(--black);">Stuffsus</strong>, nous croyons en la simplicité et en la qualité. Notre collection soigneusement sélectionnée de produits électroniques premium est conçue pour améliorer votre quotidien.
                </p>
                
                <p style="font-size: 1.125rem; line-height: 1.8; color: var(--gray-600); margin-bottom: 2rem;">
                    Fondée en 2024, notre mission est simple : proposer des produits qui allient design minimaliste, fonctionnalité exceptionnelle et durabilité.
                </p>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; margin-top: 3rem;">
                    <div style="text-align: center; padding: 2rem; background: var(--gray-100); border-radius: var(--radius);">
                        <div style="font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem;">500+</div>
                        <div style="color: var(--gray-500);">Produits</div>
                    </div>
                    <div style="text-align: center; padding: 2rem; background: var(--gray-100); border-radius: var(--radius);">
                        <div style="font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem;">10K+</div>
                        <div style="color: var(--gray-500);">Clients</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Banner -->
        <div class="cta-banner">
            <h2 class="cta-title">Rejoignez notre<br>communauté</h2>
            <form class="cta-form" onsubmit="return false;">
                <input type="email" class="cta-input" placeholder="Votre Email">
                <button type="submit" class="cta-btn">S'inscrire</button>
            </form>
        </div>
    </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
