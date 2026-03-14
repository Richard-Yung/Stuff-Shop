// Page Loader & Intro Animations
document.addEventListener('DOMContentLoaded', () => {
    const loader = document.querySelector('.page-loader');
    const header = document.querySelector('.header');
    const mobileDock = document.querySelector('.mobile-dock');
    const heroTitle = document.querySelector('.hero-title');
    const heroSearch = document.querySelector('.hero-search-bar');
    const productCards = document.querySelectorAll('.product-card');
    const filterBtns = document.querySelectorAll('.filter-btn');

    // Timeline for intro animation
    let delay = 0;

    // Hide loader
    setTimeout(() => {
        if (loader) {
            loader.classList.add('hidden');
        }
    }, 800);

    // Show header
    setTimeout(() => {
        if (header) {
            header.classList.add('visible');
        }
    }, 1000);

    // Show mobile dock
    setTimeout(() => {
        if (mobileDock) {
            mobileDock.classList.add('visible');
        }
    }, 1200);

    // Animate hero title
    setTimeout(() => {
        if (heroTitle) {
            heroTitle.style.transition = 'all 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
            heroTitle.style.opacity = '1';
            heroTitle.style.transform = 'translateY(0)';
        }
    }, 1100);

    // Animate hero search bar
    setTimeout(() => {
        if (heroSearch) {
            heroSearch.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            heroSearch.style.opacity = '1';
            heroSearch.style.transform = 'translateY(0)';
        }
    }, 1300);


    // ====== SEARCH SYSTEM ======

const searchInput = document.querySelector('#searchInput');
let currentCategory = 'all'; // mémorise la catégorie active

// Override filter behavior so search works with category
function applyFilters() {
    const searchValue = searchInput.value.trim().toLowerCase();

    productCards.forEach(card => {
        const name = card.querySelector('.product-name').textContent.toLowerCase();
        const categoryLabel = card.querySelector('.product-category').textContent.toLowerCase();
        const cardCategory = card.dataset.category;

        const matchSearch =
            name.includes(searchValue) ||
            categoryLabel.includes(searchValue);

        const matchCategory =
            currentCategory === 'all' || cardCategory === currentCategory;

        if (matchSearch && matchCategory) {
            card.style.display = 'block';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        } else {
            card.style.display = 'none';
        }
    });
}

// --- Search typing event ---
searchInput.addEventListener('input', () => {
    applyFilters();
});

// ====== CATEGORY FILTER UPDATE ======
filterBtns.forEach(btn => {
    btn.addEventListener('click', function() {
        filterBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        currentCategory = this.dataset.category;

        applyFilters();
    });
});

    // Animate product cards
    // Animate filter buttons
    filterBtns.forEach((btn, index) => {
        setTimeout(() => {
            btn.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
            btn.style.opacity = '1';
            btn.style.transform = 'translateX(0)';
        }, 1400 + (index * 100));
    });

    // Intersection Observer for product cards
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('visible');
                }, index * 100);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    productCards.forEach(card => {
        observer.observe(card);
    });

    // Parallax effect on scroll
    let ticking = false;
    
    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                handleScroll();
                ticking = false;
            });
            ticking = true;
        }
    });

    function handleScroll() {
        const scrollY = window.scrollY;
        
        // Parallax for hero title
        if (heroTitle) {
            const translateY = scrollY * 0.3;
            const opacity = 1 - (scrollY / 500);
            heroTitle.style.transform = `translateY(${translateY}px)`;
            heroTitle.style.opacity = Math.max(opacity, 0);
        }

        // Header background on scroll
        if (header) {
            if (scrollY > 100) {
                header.style.background = 'rgba(255,255,255,0.95)';
            } else {
                header.style.background = 'rgba(255,255,255,0.85)';
            }
        }
    }

    // Filter button interactions
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add to clicked
            this.classList.add('active');
            
            // Animate products (filter effect)
            const category = this.dataset.category;
            filterProducts(category);
        });
    });

    function filterProducts(category) {
        productCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
                
                setTimeout(() => {
                    card.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 50);
            }, index * 50);
        });
    }

    // Add to cart animation
    const addToCartBtns = document.querySelectorAll('.btn-cart, .product-add-btn');
    
    addToCartBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Create ripple effect
            const ripple = document.createElement('span');
            ripple.style.cssText = `
                position: absolute;
                background: rgba(255,255,255,0.6);
                border-radius: 50%;
                transform: scale(0);
                animation: ripple 0.6s linear;
                pointer-events: none;
            `;
            
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            
            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);

            // Button feedback
            const originalText = this.innerHTML;
            if (!this.classList.contains('product-add-btn')) {
                this.innerHTML = 'Added!';
                this.style.background = '#22c55e';
                this.style.borderColor = '#22c55e';
                this.style.color = '#fff';
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.style.background = '';
                    this.style.borderColor = '';
                    this.style.color = '';
                }, 1500);
            }

            // Update cart badge
            updateCartBadge();
        });
    });

    function updateCartBadge() {
        const badges = document.querySelectorAll('.cart-badge');
        badges.forEach(badge => {
            badge.style.transform = 'scale(1.5)';
            setTimeout(() => {
                badge.style.transform = 'scale(1)';
            }, 200);
        });
    }
    
    // Smooth scroll for recommendations slider
    const slider = document.querySelector('.recommendations-slider');
    const prevBtn = document.querySelector('.nav-arrow.prev');
    const nextBtn = document.querySelector('.nav-arrow.next');
    
    if (slider && prevBtn && nextBtn) {
        const cardWidth = 296; // 280px card + 16px gap
        
        prevBtn.addEventListener('click', () => {
            slider.scrollBy({ left: -cardWidth, behavior: 'smooth' });
        });
        
        nextBtn.addEventListener('click', () => {
            slider.scrollBy({ left: cardWidth, behavior: 'smooth' });
        });
    }

    // Hover effects for product cards
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Search functionality
    const searchInputs = document.querySelectorAll('input[type="search"], .hero-search-input input, .header-search input');
    
    searchInputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });

    // Mobile dock touch feedback
    const dockItems = document.querySelectorAll('.dock-item');
    
    dockItems.forEach(item => {
        item.addEventListener('touchstart', function() {
            this.style.transform = 'scale(0.9)';
        });
        
        item.addEventListener('touchend', function() {
            this.style.transform = 'scale(1)';
        });
    });

    // Page transition for links
    const pageLinks = document.querySelectorAll('a[href^="/"]:not([target]), a[href$=".php"]:not([target])');
    
    pageLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            if (href && !href.includes('#')) {
                e.preventDefault();
                
                // Fade out effect
                document.body.style.opacity = '0';
                document.body.style.transition = 'opacity 0.3s ease';
                
                setTimeout(() => {
                    window.location.href = href;
                }, 300);
            }
        });
    });

    // Fade in on page load
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
    }, 100);
});

// Add ripple animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Quantity controls
function updateQuantity(id, change) {
    const qtyElement = document.querySelector(`#qty-${id}`);
    if (qtyElement) {
        let qty = parseInt(qtyElement.textContent) + change;
        if (qty < 1) qty = 1;
        if (qty > 99) qty = 99;
        qtyElement.textContent = qty;
        
        // Animate
        qtyElement.style.transform = 'scale(1.2)';
        setTimeout(() => {
            qtyElement.style.transform = 'scale(1)';
        }, 150);
    }
}



// =======================
// CART ENGINE (LocalStorage)
// =======================
const CART_KEY = 'shop_cart_v1';

// Utility: read/write cart
function loadCart() {
    try {
        const raw = localStorage.getItem(CART_KEY);
        return raw ? JSON.parse(raw) : [];
    } catch (e) {
        console.error('loadCart error', e);
        return [];
    }
}
function saveCart(cart) {
    try {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
        // dispatch event to sync across tabs/pages
        window.dispatchEvent(new Event('cartUpdated'));
    } catch (e) {
        console.error('saveCart error', e);
    }
}

// Find item by id in cart
function findCartItem(cart, id) {
    return cart.find(item => String(item.id) === String(id));
}

// Add item (or increment qty)
function addToCartFromProductData(productData, qty = 1) {
    if (!productData || !productData.id) return;

    const cart = loadCart();
    const existing = findCartItem(cart, productData.id);
    if (existing) {
        existing.quantity = Math.min(99, existing.quantity + qty);
    } else {
        cart.push({
            id: String(productData.id),
            name: productData.name || '',
            price: Number(productData.price) || 0,
            image: productData.image || '',
            quantity: qty
        });
    }
    saveCart(cart);
    showCartFeedback(); // visual feedback + badge
}

// Remove item
function removeFromCart(id) {
    let cart = loadCart();
    cart = cart.filter(item => String(item.id) !== String(id));
    saveCart(cart);
    renderCartPage(); // if on cart page
    updateCartBadges();
}

// Update quantity
function updateCartQuantity(id, newQty) {
    const cart = loadCart();
    const it = findCartItem(cart, id);
    if (!it) return;
    it.quantity = Math.max(1, Math.min(99, Number(newQty)));
    saveCart(cart);
    renderCartPage();
    updateCartBadges();
}

// Cart totals
function cartTotals() {
    const cart = loadCart();
    const totalItems = cart.reduce((s, i) => s + i.quantity, 0);
    const totalPrice = cart.reduce((s, i) => s + (i.price * i.quantity), 0);
    return { totalItems, totalPrice, cart };
}

// ========== Badge & feedback ==========
function updateCartBadges() {
    const { totalItems } = cartTotals();
    const badges = document.querySelectorAll('.cart-badge');
    badges.forEach(b => {
        b.textContent = totalItems;
        b.style.transform = 'scale(1.2)';
        setTimeout(() => b.style.transform = 'scale(1)', 150);
    });
}

// small visual feedback on add
function showCartFeedback() {
    updateCartBadges();
    // optional: small toast or animation
    const toast = document.createElement('div');
    toast.className = 'cart-toast';
    toast.textContent = 'Ajouté au panier';
    toast.style.cssText = 'position:fixed;right:16px;bottom:80px;background:#111;color:#fff;padding:8px 12px;border-radius:8px;z-index:9999;opacity:0;transform:translateY(8px);transition:all .25s';
    document.body.appendChild(toast);
    requestAnimationFrame(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
    });
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(8px)';
        setTimeout(() => toast.remove(), 300);
    }, 1200);
}

// ========== Event delegation for Add to Cart (works after AJAX too) ==========
document.addEventListener('click', function(e) {
    // .btn-cart or .product-add-btn
    const addBtn = e.target.closest('.btn-cart, .product-add-btn');
    if (!addBtn) return;

    // Prevent default navigation or link
    e.preventDefault();
    e.stopPropagation();

    // Find product card ancestor
    const card = addBtn.closest('.product-card');
    if (!card) {
        // fallback: try to find product info from DOM nearby
        console.warn('Add to cart: product card not found');
        return;
    }

    // Read data attributes first (recommended)
    const productData = {
        id: card.dataset.id || (card.querySelector('a') ? card.querySelector('a').getAttribute('href').split('id=')[1] : null),
        price: card.dataset.price || extractPrice(card.querySelector('.product-price')?.textContent),
        name: card.dataset.name || card.querySelector('.product-name')?.textContent?.trim(),
        image: card.dataset.image || card.querySelector('img')?.getAttribute('src')
    };

    addToCartFromProductData(productData, 1);

    // Keep existing ripple + UI feedback from your code:
    // (the ripple code likely already ran — if not, we can call it here)
});

// Helper: extract numeric price from formatted string (fallback)
function extractPrice(text) {
    if (!text) return 0;
    // remove non numeric characters except dot and comma
    const cleaned = text.replace(/[^\d.,-]/g, '').replace(',', '.');
    const parsed = parseFloat(cleaned);
    return isNaN(parsed) ? 0 : parsed;
}

// Keep cart badges up-to-date on page load
updateCartBadges();

// Sync across tabs: when localStorage changes, update badges and cart page
window.addEventListener('storage', (e) => {
    if (e.key === CART_KEY) {
        updateCartBadges();
        renderCartPage();
    }
});
window.addEventListener('cartUpdated', () => {
    updateCartBadges();
});

// ========== Render cart page dynamically (use in cart.php) ==========
function renderCartPage() {
    const cartContainer = document.querySelector('#cart-items-container');
    const cartTotalsEl = document.querySelector('#cart-totals');
    if (!cartContainer) return; // not on cart page

    const { cart, totalItems, totalPrice } = cartTotals();

    cartContainer.innerHTML = '';

    if (!cart || cart.length === 0) {
        cartContainer.innerHTML = `<div class="cart-empty">
            <h2>Votre panier est vide</h2>
            <a href="/shop.php" class="btn">Commencer vos achats</a>
        </div>`;
        if (cartTotalsEl) cartTotalsEl.innerHTML = '';
        return;
    }

    // build items
    cart.forEach(item => {
        const itemRow = document.createElement('div');
        itemRow.className = 'cart-item';
        itemRow.innerHTML = `
            <div class="cart-item-image"><img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}"></div>
            <div class="cart-item-info">
                <h3 class="cart-item-name">${escapeHtml(item.name)}</h3>
                <p class="cart-item-price">${formatPrice(item.price)}</p>
                <div class="quantity-controls">
                    <button class="qty-btn" data-action="decrease" data-id="${item.id}">-</button>
                    <span class="qty-value" id="qty-${item.id}">${item.quantity}</span>
                    <button class="qty-btn" data-action="increase" data-id="${item.id}">+</button>
                    <button class="remove-btn" data-id="${item.id}" style="margin-left:12px;color:#ef4444;background:none;border:none;cursor:pointer">Supprimer</button>
                </div>
            </div>
        `;
        cartContainer.appendChild(itemRow);
    });

    if (cartTotalsEl) {
        cartTotalsEl.innerHTML = `
            <div class="cart-summary">
                <div>Articles: <strong>${totalItems}</strong></div>
                <div>Total: <strong>${formatPrice(totalPrice)}</strong></div>
            </div>
            <div style="margin-top:12px;">
                <a href="/checkout.php" class="btn-buy">Passer à la caisse</a>
            </div>
        `;
    }
}

// small helper to prevent XSS in inserted HTML
function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>"']/g, function(m) {
        return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[m];
    });
}

// format to currency (simple)
function formatPrice(value) {
    return new Intl.NumberFormat(undefined, { style: 'currency', currency: 'USD' }).format(Number(value));
}

// Handle clicks inside cart (increase/decrease/remove)
document.addEventListener('click', function(e) {
    const incBtn = e.target.closest('button[data-action="increase"]');
    const decBtn = e.target.closest('button[data-action="decrease"]');
    const removeBtn = e.target.closest('.remove-btn');

    if (incBtn) {
        const id = incBtn.dataset.id;
        const cart = loadCart();
        const it = findCartItem(cart, id);
        if (it) {
            updateCartQuantity(id, it.quantity + 1);
        }
        return;
    }
    if (decBtn) {
        const id = decBtn.dataset.id;
        const cart = loadCart();
        const it = findCartItem(cart, id);
        if (it) {
            updateCartQuantity(id, Math.max(1, it.quantity - 1));
        }
        return;
    }
    if (removeBtn) {
        const id = removeBtn.dataset.id;
        removeFromCart(id);
        return;
    }
});

// Render immediately if on cart page
document.addEventListener('DOMContentLoaded', () => {
    renderCartPage();
});