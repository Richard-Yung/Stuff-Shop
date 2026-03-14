<?php
session_start();

$ADMIN_USER = 'stuffshop';
$ADMIN_PASS = 'stuffshop2026';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

function verifyCsrf() {
    return isset($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

$mongoExtensionLoaded = extension_loaded('mongodb');
$client = null;
$collection = null;
$mongoConnected = false;
$mongoError = '';

if ($mongoExtensionLoaded) {
    require_once __DIR__ . '/../vendor/autoload.php';
    $mongoUri = getenv('MONGODB_URI') ?: 'mongodb://localhost:27017';
    
    try {
        $client = new MongoDB\Client($mongoUri);
        $collection = $client->stuffshop->products;
        $mongoConnected = true;
    } catch (Exception $e) {
        $mongoError = $e->getMessage();
    }
} else {
    $mongoError = 'Extension MongoDB PHP non chargée. Veuillez configurer MONGODB_URI.';
}

$message = '';
$messageType = '';

if (isset($_POST['login'])) {
    if ($_POST['username'] === $ADMIN_USER && $_POST['password'] === $ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $ADMIN_USER;
    } else {
        $message = 'Identifiants incorrects';
        $messageType = 'error';
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: dashboard.php');
    exit;
}

$isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

if ($isLoggedIn && $mongoConnected) {
    if (isset($_POST['add_product']) && verifyCsrf()) {
        $product = [
            'name' => $_POST['name'],
            'price' => floatval($_POST['price']),
            'description' => $_POST['description'],
            'image' => $_POST['image'],
            'category' => $_POST['category'],
            'created_at' => new MongoDB\BSON\UTCDateTime()
        ];
        try {
            $collection->insertOne($product);
            $message = 'Produit ajouté avec succès';
            $messageType = 'success';
        } catch (Exception $e) {
            $message = 'Erreur lors de l\'ajout: ' . $e->getMessage();
            $messageType = 'error';
        }
    }

    if (isset($_POST['update_product']) && verifyCsrf()) {
        $id = new MongoDB\BSON\ObjectId($_POST['product_id']);
        $update = [
            '$set' => [
                'name' => $_POST['name'],
                'price' => floatval($_POST['price']),
                'description' => $_POST['description'],
                'image' => $_POST['image'],
                'category' => $_POST['category'],
                'updated_at' => new MongoDB\BSON\UTCDateTime()
            ]
        ];
        try {
            $collection->updateOne(['_id' => $id], $update);
            $message = 'Produit mis à jour avec succès';
            $messageType = 'success';
        } catch (Exception $e) {
            $message = 'Erreur lors de la mise à jour: ' . $e->getMessage();
            $messageType = 'error';
        }
    }

    if (isset($_POST['delete_product']) && verifyCsrf() && !empty($_POST['product_id'])) {
        try {
            $id = new MongoDB\BSON\ObjectId($_POST['product_id']);
            $collection->deleteOne(['_id' => $id]);
            $message = 'Produit supprimé avec succès';
            $messageType = 'success';
        } catch (Exception $e) {
            $message = 'Erreur lors de la suppression: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}

$products = [];
$editProduct = null;
if ($isLoggedIn && $mongoConnected) {
    try {
        $products = $collection->find()->toArray();
    } catch (Exception $e) {
        $message = 'Erreur de connexion MongoDB: ' . $e->getMessage();
        $messageType = 'error';
    }

    if (isset($_GET['edit']) && !empty($_GET['edit'])) {
        try {
            $id = new MongoDB\BSON\ObjectId($_GET['edit']);
            $editProduct = $collection->findOne(['_id' => $id]);
        } catch (Exception $e) {
            $message = 'Produit non trouvé';
            $messageType = 'error';
        }
    }
}

$currentPage = $_GET['page'] ?? 'dashboard';
$categories = ['Headphones', 'Audio', 'Cameras', 'Accessories', 'Electronics'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StuffShop Admin</title>
    <link rel="stylesheet" href="../CSS/dashboard.css">
</head>
<body>
    <?php if (!$isLoggedIn): ?>
    <div class="login-container">
        <div class="login-box">
            <h1>StuffShop Admin</h1>
            <p class="login-subtitle">Connectez-vous pour accéder au tableau de bord</p>
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Utilisateur</label>
                    <input type="text" id="username" name="username" required placeholder="Nom d'utilisateur">
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required placeholder="Mot de passe">
                </div>
                <button type="submit" name="login" class="btn btn-primary btn-full">Se connecter</button>
            </form>
        </div>
    </div>
    <?php else: ?>
    <div class="admin-container">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2>StuffShop</h2>
                <span class="admin-badge">Admin</span>
            </div>
            <nav class="sidebar-nav">
                <a href="?page=dashboard" class="nav-item <?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">
                    <span class="nav-icon">📊</span>
                    Dashboard
                </a>
                <a href="?page=products" class="nav-item <?php echo $currentPage === 'products' ? 'active' : ''; ?>">
                    <span class="nav-icon">📦</span>
                    Produits
                </a>
                <a href="?page=add" class="nav-item <?php echo $currentPage === 'add' ? 'active' : ''; ?>">
                    <span class="nav-icon">➕</span>
                    Ajouter un produit
                </a>
                <a href="?logout=1" class="nav-item nav-logout">
                    <span class="nav-icon">🚪</span>
                    Déconnexion
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-header">
                <button class="menu-toggle" id="menuToggle">☰</button>
                <h1 class="page-title">
                    <?php 
                    switch($currentPage) {
                        case 'dashboard': echo 'Dashboard'; break;
                        case 'products': echo 'Gestion des Produits'; break;
                        case 'add': echo 'Ajouter un Produit'; break;
                        default: echo 'Dashboard';
                    }
                    ?>
                </h1>
                <div class="user-info">
                    <span>Bonjour, <?php echo htmlspecialchars($_SESSION['admin_user']); ?></span>
                </div>
            </header>

            <div class="content-area">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>

                <?php if (!$mongoConnected): ?>
                    <div class="alert alert-error">
                        <strong>Connexion MongoDB requise</strong><br>
                        Veuillez configurer la variable d'environnement MONGODB_URI avec votre URI MongoDB.
                    </div>
                <?php endif; ?>

                <?php if ($currentPage === 'dashboard'): ?>
                <div class="dashboard-stats">
                    <div class="stat-card">
                        <div class="stat-icon">📦</div>
                        <div class="stat-info">
                            <span class="stat-number"><?php echo count($products); ?></span>
                            <span class="stat-label">Produits</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">🏷️</div>
                        <div class="stat-info">
                            <span class="stat-number"><?php echo count($categories); ?></span>
                            <span class="stat-label">Catégories</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">💰</div>
                        <div class="stat-info">
                            <span class="stat-number">$<?php echo number_format(array_sum(array_map(fn($p) => $p['price'] ?? 0, $products)), 2); ?></span>
                            <span class="stat-label">Valeur totale</span>
                        </div>
                    </div>
                </div>

                <div class="recent-products">
                    <h2>Produits récents</h2>
                    <div class="products-grid">
                        <?php 
                        $recentProducts = array_slice($products, 0, 6);
                        foreach ($recentProducts as $product): 
                        ?>
                        <div class="product-card">
                            <img src="<?php echo htmlspecialchars($product['image'] ?? 'https://via.placeholder.com/150'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-price">$<?php echo number_format($product['price'] ?? 0, 2); ?></p>
                                <span class="product-category"><?php echo htmlspecialchars($product['category'] ?? 'Non catégorisé'); ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($recentProducts)): ?>
                            <p class="no-products">Aucun produit pour le moment</p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($currentPage === 'products'): ?>
                <div class="products-section">
                    <div class="section-header">
                        <h2>Tous les produits</h2>
                        <a href="?page=add" class="btn btn-primary">+ Ajouter</a>
                    </div>
                    
                    <?php if ($editProduct): ?>
                    <div class="edit-form-container">
                        <h3>Modifier le produit</h3>
                        <form method="POST" class="product-form">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                            <input type="hidden" name="product_id" value="<?php echo (string)$editProduct['_id']; ?>">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="name">Nom du produit</label>
                                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($editProduct['name']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="price">Prix ($)</label>
                                    <input type="number" id="price" name="price" step="0.01" value="<?php echo $editProduct['price']; ?>" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" rows="3" required><?php echo htmlspecialchars($editProduct['description'] ?? ''); ?></textarea>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="image">URL de l'image</label>
                                    <input type="url" id="image" name="image" value="<?php echo htmlspecialchars($editProduct['image'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="category">Catégorie</label>
                                    <select id="category" name="category" required>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat; ?>" <?php echo ($editProduct['category'] ?? '') === $cat ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="submit" name="update_product" class="btn btn-primary">Mettre à jour</button>
                                <a href="?page=products" class="btn btn-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>

                    <div class="products-table-container">
                        <table class="products-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Nom</th>
                                    <th>Prix</th>
                                    <th>Catégorie</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><img src="<?php echo htmlspecialchars($product['image'] ?? 'https://via.placeholder.com/50'); ?>" alt="" class="table-img"></td>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td>$<?php echo number_format($product['price'] ?? 0, 2); ?></td>
                                    <td><span class="category-badge"><?php echo htmlspecialchars($product['category'] ?? 'N/A'); ?></span></td>
                                    <td class="actions-cell">
                                        <a href="?page=products&edit=<?php echo (string)$product['_id']; ?>" class="btn btn-small btn-edit">Modifier</a>
                                        <button class="btn btn-small btn-delete" onclick="confirmDelete('<?php echo (string)$product['_id']; ?>', <?php echo json_encode($product['name']); ?>)">Supprimer</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($products)): ?>
                                <tr>
                                    <td colspan="5" class="no-data">Aucun produit trouvé</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($currentPage === 'add'): ?>
                <div class="add-product-section">
                    <form method="POST" class="product-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Nom du produit</label>
                                <input type="text" id="name" name="name" required placeholder="Ex: Casque Bluetooth">
                            </div>
                            <div class="form-group">
                                <label for="price">Prix ($)</label>
                                <input type="number" id="price" name="price" step="0.01" required placeholder="29.99">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="4" required placeholder="Description détaillée du produit..."></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="image">URL de l'image</label>
                                <input type="url" id="image" name="image" required placeholder="https://example.com/image.jpg">
                            </div>
                            <div class="form-group">
                                <label for="category">Catégorie</label>
                                <select id="category" name="category" required>
                                    <option value="">Sélectionner une catégorie</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" name="add_product" class="btn btn-primary">Ajouter le produit</button>
                            <button type="reset" class="btn btn-secondary">Réinitialiser</button>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <h3>Confirmer la suppression</h3>
            <p>Êtes-vous sûr de vouloir supprimer <strong id="deleteProductName"></strong> ?</p>
            <form method="POST" id="deleteForm">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <input type="hidden" name="product_id" id="deleteProductId" value="">
                <div class="modal-actions">
                    <button type="submit" name="delete_product" class="btn btn-delete">Supprimer</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Annuler</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script src="../JS/dashboard.js"></script>
</body>
</html>
