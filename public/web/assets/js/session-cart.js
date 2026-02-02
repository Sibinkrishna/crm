(() => {
    const API_ENDPOINT = 'api/session_cart.php';
    const overlay = document.getElementById('drawerOverlay');
    const panel = document.getElementById('drawerPanel');
    const titleEl = document.getElementById('drawerTitle');
    const listEl = document.getElementById('drawerList');
    const emptyEl = document.getElementById('drawerEmpty');
    const summaryEl = document.getElementById('drawerSummary');
    const checkoutBtn = document.getElementById('drawerCheckoutBtn');
    const cartCountEl = document.getElementById('cartCount');
    const wishlistCountEl = document.getElementById('wishlistCount');

    if (!overlay || !panel) {
        return;
    }

    let currentType = null;

    const formatCurrency = (value) =>
        '₹' +
        Number(value || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });

    const toggleBodyScroll = (shouldDisable) => {
        document.body.style.overflow = shouldDisable ? 'hidden' : '';
    };

    const closeDrawer = () => {
        overlay.classList.remove('open');
        panel.classList.remove('open');
        panel.setAttribute('aria-hidden', 'true');
        toggleBodyScroll(false);
    };

    const openDrawer = (type) => {
        currentType = type;
        titleEl.textContent = type === 'cart' ? 'Your Cart' : 'Your Wishlist';
        emptyEl.textContent =
            type === 'cart' ? 'Your cart is empty.' : 'Your wishlist is empty.';
        overlay.classList.add('open');
        panel.classList.add('open');
        panel.setAttribute('aria-hidden', 'false');
        toggleBodyScroll(true);
        fetchSession(type, true);
    };

    const updateCounts = (type, data) => {
        if (type === 'cart' && cartCountEl) {
            cartCountEl.textContent =
                data && typeof data.totalQuantity !== 'undefined' ?
                data.totalQuantity :
                data.count || 0;
        }
        if (type === 'wishlist' && wishlistCountEl) {
            wishlistCountEl.textContent = data.count || 0;
        }
    };

    const renderDrawer = (type, data) => {
        listEl.innerHTML = '';
        if (!data.items || data.items.length === 0) {
            emptyEl.classList.remove('d-none');
            summaryEl.innerHTML = '';
            checkoutBtn.classList.add('d-none');
            return;
        }

        emptyEl.classList.add('d-none');
        data.items.forEach((item) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'drawer-item';

            const thumb = document.createElement('div');
            thumb.className = 'drawer-item-thumb';
            thumb.innerHTML = `<img src="${item.image || 'images/products/placeholder.jpg'}" alt="${item.name}">`;

            const body = document.createElement('div');
            body.className = 'drawer-item-body';
            body.innerHTML = `
                <div class="drawer-item-title">${item.name || 'Unnamed product'}</div>
                <div class="drawer-item-price">${formatCurrency(item.price || 0)}</div>
            `;

            const meta = document.createElement('div');
            meta.className = 'drawer-item-meta';
            if (type === 'cart') {
                meta.textContent = `Quantity: ${item.quantity || 1}`;
            } else {
                meta.textContent = item.price ? `Price: ${formatCurrency(item.price)}` : '';
            }
            body.appendChild(meta);

            if (type === 'cart') {
                const actions = document.createElement('div');
                actions.className = 'drawer-item-actions';

                const minusBtn = document.createElement('button');
                minusBtn.type = 'button';
                minusBtn.textContent = '−';
                minusBtn.addEventListener('click', () => {
                    const newQty = Math.max(0, (item.quantity || 1) - 1);
                    updateQuantity(item.id, newQty);
                });

                const plusBtn = document.createElement('button');
                plusBtn.type = 'button';
                plusBtn.textContent = '+';
                plusBtn.addEventListener('click', () => {
                    updateQuantity(item.id, (item.quantity || 1) + 1);
                });

                actions.appendChild(minusBtn);
                actions.appendChild(plusBtn);
                body.appendChild(actions);
            }

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'drawer-item-remove';
            removeBtn.textContent = 'Remove';
            removeBtn.addEventListener('click', () => {
                removeFromSession(type, item.id);
            });

            wrapper.appendChild(thumb);
            wrapper.appendChild(body);
            wrapper.appendChild(removeBtn);

            listEl.appendChild(wrapper);
        });

        if (type === 'cart') {
            summaryEl.innerHTML = `
                <div class="drawer-summary-row">
                    <span>Total Items</span>
                    <span>${data.totalQuantity || 0}</span>
                </div>
                <div class="drawer-summary-row">
                    <span>Subtotal</span>
                    <span>${formatCurrency(data.totalAmount || 0)}</span>
                </div>
            `;
            checkoutBtn.classList.toggle('d-none', (data.totalQuantity || 0) === 0);
        } else {
            summaryEl.innerHTML = '';
            checkoutBtn.classList.add('d-none');
        }
    };

    const fetchSession = (type, shouldRender = false) =>
        fetch(`${API_ENDPOINT}?type=${type}`)
        .then((response) => response.json())
        .then((data) => {
            updateCounts(type, data);
            if (shouldRender && currentType === type) {
                renderDrawer(type, data);
            }
            return data;
        })
        .catch((error) => console.error('Session fetch error:', error));

    const addToSession = (type, payload) =>
        fetch(`${API_ENDPOINT}?type=${type}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload),
        })
        .then((response) => response.json())
        .then((data) => {
            updateCounts(type, data);
            if (currentType === type) {
                renderDrawer(type, data);
            }
            return data;
        })
        .catch((error) => {
            console.error('Session add error:', error);
        });

    const removeFromSession = (type, id) =>
        fetch(`${API_ENDPOINT}?type=${type}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id=${encodeURIComponent(id)}`,
        })
        .then((response) => response.json())
        .then((data) => {
            updateCounts(type, data);
            if (currentType === type) {
                renderDrawer(type, data);
            }
            return data;
        })
        .catch((error) => console.error('Session remove error:', error));

    const updateQuantity = (id, quantity) =>
        fetch(`${API_ENDPOINT}?type=cart`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id=${encodeURIComponent(id)}&quantity=${encodeURIComponent(quantity)}`,
        })
        .then((response) => response.json())
        .then((data) => {
            updateCounts('cart', data);
            if (currentType === 'cart') {
                renderDrawer('cart', data);
            }
        })
        .catch((error) => console.error('Quantity update error:', error));

    document.querySelectorAll('.js-open-drawer').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            const type = trigger.dataset.drawer;
            openDrawer(type === 'wishlist' ? 'wishlist' : 'cart');
        });
    });

    overlay.addEventListener('click', closeDrawer);
    const closeBtn = panel.querySelector('.drawer-close');
    if (closeBtn) {
        closeBtn.addEventListener('click', closeDrawer);
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && panel.classList.contains('open')) {
            closeDrawer();
        }
    });

    fetchSession('cart');
    fetchSession('wishlist');

    window.openDrawer = openDrawer;
    window.addToSession = addToSession;
    window.removeFromSession = removeFromSession;

    const getProductPayload = (element) => ({
        id: element.dataset.id,
        name: element.dataset.name || 'Unknown item',
        price: parseFloat(element.dataset.price || '0'),
        image: element.dataset.image || '',
        url: element.dataset.url || '',
    });

    const updateWishlistButtonState = (button, items = []) => {
        if (!button) return;
        const exists = items.some((item) => String(item.id) === String(button.dataset.id));
        button.classList.toggle('active', exists);
        const tooltip = button.querySelector('.tooltip');
        if (tooltip) {
            tooltip.textContent = exists ? 'Remove from Wishlist' : 'Add to Wishlist';
        }
    };

    document.addEventListener('click', (event) => {
        const cartBtn = event.target.closest('.js-add-to-cart');
        if (cartBtn) {
            event.preventDefault();
            const payload = getProductPayload(cartBtn);
            payload.quantity = parseInt(cartBtn.dataset.quantity || '1', 10) || 1;
            addToSession('cart', payload) ? .then(() => {
                if (typeof openDrawer === 'function') {
                    openDrawer('cart');
                }
            });
            return;
        }

        const wishlistBtn = event.target.closest('.js-toggle-wishlist');
        if (wishlistBtn) {
            event.preventDefault();
            const payload = getProductPayload(wishlistBtn);
            addToSession('wishlist', payload) ? .then((data) => {
                if (data && Array.isArray(data.items)) {
                    updateWishlistButtonState(wishlistBtn, data.items);
                }
                if (typeof openDrawer === 'function') {
                    openDrawer('wishlist');
                }
            });
        }
    });
})();