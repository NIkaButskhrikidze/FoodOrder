// BASE_URL გადმოცემულია footer.php-დან: var BASE_URL = '...';

document.addEventListener('DOMContentLoaded', function() {
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
        document.addEventListener('click', function(e) {
            if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
                navMenu.classList.remove('active');
            }
        });
    }

    const addToCartForms = document.querySelectorAll('.add-to-cart-form');
    addToCartForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(form);
            fetch(BASE_URL + 'user/cart.php', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(function(response) {
                if (response.ok) {
                    showToast('✅ დაემატა კალათაში!');
                }
            }).catch(function() {
                form.submit();
            });
        });
    });

    function showToast(message) {
        let toast = document.getElementById('cartToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'cartToast';
            toast.className = 'toast';
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.classList.add('show');
        setTimeout(function() {
            toast.classList.remove('show');
        }, 2500);
    }

    const qtyMinusBtns = document.querySelectorAll('.qty-minus');
    const qtyPlusBtns = document.querySelectorAll('.qty-plus');

    qtyMinusBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.qty-input');
            let val = parseInt(input.value) || 1;
            if (val > 1) {
                input.value = val - 1;
                updateCartQuantity(this.dataset.cartId, input.value);
            }
        });
    });

    qtyPlusBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.qty-input');
            let val = parseInt(input.value) || 1;
            input.value = val + 1;
            updateCartQuantity(this.dataset.cartId, input.value);
        });
    });

    function updateCartQuantity(cartId, quantity) {
        const form = document.querySelector('.qty-control') ? document.querySelector('.qty-control').closest('form') : null;
        if (form) {
            const qtyInput = form.querySelector('input[name="quantity"]');
            if (qtyInput) qtyInput.value = quantity;
            form.submit();
        } else {
            const formData = new FormData();
            formData.append('cart_id', cartId);
            formData.append('quantity', quantity);
            formData.append('update_quantity', '1');
            fetch(BASE_URL + 'user/cart.php', {
                method: 'POST',
                body: formData
            }).then(function() {
                location.reload();
            });
        }
    }

    const categoryTabs = document.querySelectorAll('.category-tab');
    categoryTabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            categoryTabs.forEach(function(t) { t.classList.remove('active'); });
            this.classList.add('active');
        });
    });
});
