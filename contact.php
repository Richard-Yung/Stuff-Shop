<?php
require_once __DIR__ . '/includes/products-data.php';
require_once __DIR__ . '/includes/header.php';
?>

    <div class="page-content pb-dock">
        <div class="container" style="padding-top: 2rem; padding-bottom: 4rem;">
            <h1 class="page-title">Contact</h1>
            <p class="page-subtitle">Une question ? N'hésitez pas à nous contacter.</p>
            
            <div style="display: grid; grid-template-columns: 1fr; gap: 3rem; margin-top: 3rem; max-width: 600px;">
                <form onsubmit="return false;">
                    <div class="form-group">
                        <label class="form-label">Nom</label>
                        <input type="text" class="form-input" placeholder="John Doe">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" placeholder="john@example.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message</label>
                        <textarea class="form-textarea" placeholder="Comment pouvons-nous vous aider ?"></textarea>
                    </div>
                    <button type="submit" class="form-btn">Envoyer le message</button>
                </form>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
