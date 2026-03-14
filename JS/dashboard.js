document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const deleteModal = document.getElementById('deleteModal');
    const deleteProductName = document.getElementById('deleteProductName');
    const deleteProductId = document.getElementById('deleteProductId');

    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });

        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    }

    window.confirmDelete = function(productId, productName) {
        if (deleteModal && deleteProductName && deleteProductId) {
            deleteProductName.textContent = productName;
            deleteProductId.value = productId;
            deleteModal.classList.add('active');
        }
    };

    window.closeModal = function() {
        if (deleteModal) {
            deleteModal.classList.remove('active');
        }
    };

    if (deleteModal) {
        deleteModal.addEventListener('click', function(e) {
            if (e.target === deleteModal) {
                closeModal();
            }
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });

    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function() {
                alert.remove();
            }, 300);
        }, 5000);
    });

    const imageInputs = document.querySelectorAll('input[name="image"]');
    imageInputs.forEach(function(input) {
        input.addEventListener('blur', function() {
            const url = this.value;
            if (url && isValidUrl(url)) {
                let preview = this.parentElement.querySelector('.image-preview');
                if (!preview) {
                    preview = document.createElement('img');
                    preview.className = 'image-preview';
                    preview.style.cssText = 'max-width: 100px; max-height: 100px; margin-top: 10px; border-radius: 8px;';
                    this.parentElement.appendChild(preview);
                }
                preview.src = url;
                preview.onerror = function() {
                    this.remove();
                };
            }
        });
    });

    function isValidUrl(string) {
        try {
            new URL(string);
            return true;
        } catch (_) {
            return false;
        }
    }

    const forms = document.querySelectorAll('.product-form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Chargement...';
            }
        });
    });
});
