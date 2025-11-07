document.addEventListener('DOMContentLoaded', function() {
    initProductImageGallery();
    initQuantityControls();
    initAddToCartButton();
    initBuyNowButton();
});

function initProductImageGallery() {
    document.querySelectorAll('.product-thumbnail').forEach(thumbnail => {
        thumbnail.addEventListener('click', function() {
            const mainImage = document.getElementById('mainProductImage');
            const newImageSrc = this.getAttribute('data-main-image');

            mainImage.src = newImageSrc;

            document.querySelectorAll('.product-thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            this.classList.add('active');
        });
    });
}

function initQuantityControls() {
    const quantityValue = document.querySelector('.quantity-value');
    const quantityBtns = document.querySelectorAll('.quantity-btn');
    const quantityInput = document.getElementById('quantity-input');

    if (!quantityValue || quantityBtns.length === 0) return;

    const maxStockElement = document.querySelector('[data-max-stock]');
    const maxStock = maxStockElement ? parseInt(maxStockElement.dataset.maxStock) : 999;
    let quantity = 1;

    quantityBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.dataset.action;
            if (action === 'increase' && quantity < maxStock) {
                quantity++;
            } else if (action === 'decrease' && quantity > 1) {
                quantity--;
            }
            quantityValue.textContent = quantity;
            quantityValue.dataset.quantity = quantity;
            if (quantityInput) {
                quantityInput.value = quantity;
            }
        });
    });
}

function getQuantity() {
    const quantityValue = document.querySelector('.quantity-value');
    return quantityValue ? parseInt(quantityValue.dataset.quantity || quantityValue.textContent) : 1;
}

async function addToCart(productId, quantity) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]');

    if (!csrfToken) {
        throw new Error('CSRF token no encontrado');
    }

    const response = await fetch(`/cart/add/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.content
        },
        body: JSON.stringify({ quantity })
    });

    if (!response.ok) {
        throw new Error('Error en la respuesta del servidor');
    }

    return await response.json();
}

function updateCartBadge(count) {
    const badge = document.getElementById('cart-badge');
    if (badge) {
        badge.textContent = count;
    }
}

function showAddToCartFeedback(button) {
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="bi bi-check-circle me-1"></i> Agregado';
    button.disabled = true;
    button.classList.remove('btn-outline-custom');
    button.classList.add('btn-success');

    setTimeout(() => {
        button.innerHTML = originalText;
        button.disabled = false;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-custom');
    }, 2000);
}

function initAddToCartButton() {
    const addToCartBtn = document.getElementById('add-to-cart-btn');

    if (!addToCartBtn) return;

    addToCartBtn.addEventListener('click', async function() {
        const productId = this.dataset.productId;
        const quantity = getQuantity();

        try {
            const data = await addToCart(productId, quantity);

            if (data.success) {
                updateCartBadge(data.cartCount);
                showAddToCartFeedback(this);
            }
        } catch (error) {
            console.error('Error al agregar al carrito:', error);
            alert('Error al agregar el producto al carrito');
        }
    });
}

function initBuyNowButton() {
    const buyNowBtn = document.getElementById('buy-now-btn');

    if (!buyNowBtn) return;

    buyNowBtn.addEventListener('click', async function() {
        const productId = this.dataset.productId;
        const quantity = getQuantity();
        const checkoutUrl = this.dataset.checkoutUrl;

        if (!checkoutUrl) {
            console.error('URL de checkout no encontrada');
            return;
        }

        try {
            const data = await addToCart(productId, quantity);

            if (data.success) {
                window.location.href = checkoutUrl;
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error al procesar la compra');
        }
    });
}
