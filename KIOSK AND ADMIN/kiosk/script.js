
if (document.getElementById('order-now')) {
    document.getElementById('order-now').addEventListener('click', function() {
        window.location.href = 'menu.html';
    });
}

if (document.querySelector('.categories')) {
    loadProducts();

    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.category-section').forEach(s => s.classList.remove('active'));
            this.classList.add('active');
            document.getElementById(category).classList.add('active');
        });
    });

    if (document.getElementById('view-cart')) {
        document.getElementById('view-cart').addEventListener('click', function() {
            window.location.href = 'cart.html';
        });
    }

    if (document.getElementById('sync-btn')) {
        document.getElementById('sync-btn').addEventListener('click', function() {
            syncOrders();
        });
    }
}


function loadProducts() {
    alert('Loading products');
    fetch('../backend/get_products.php', { cache: 'no-cache' })
        .then(response => response.json())
        .then(products => {
            alert('Fetched ' + products.length + ' products');
            const categories = { food: [], drinks: [], beverages: [] };
            products.forEach(product => {
                const category = product.category.toLowerCase();
                if (categories[category]) {
                    categories[category].push(product);
                }
            });

            Object.keys(categories).forEach(cat => {
                const container = document.getElementById(cat);
                container.innerHTML = '';
                categories[cat].forEach(product => {
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'item';
                    itemDiv.innerHTML = `
                        <img src="images/${product.name.toLowerCase()}.jpg" alt="${product.name}" onerror="this.src='images/default.jpg'">
                        <h3>${product.name}</h3>
                        <p>₱${product.price}</p>
                        <button class="add-to-cart" data-name="${product.name}" data-price="${product.price}">Add to Cart</button>
                    `;
                    container.appendChild(itemDiv);
                });
            });
``
            document.querySelectorAll('.add-to-cart').forEach(btn => {
                btn.addEventListener('click', function() {
                    const name = this.getAttribute('data-name');
                    const price = parseFloat(this.getAttribute('data-price'));
                    addToCart({name, price});
                    alert(`${name} added to cart!`);
                });
            });
        })
        .catch(error => {
            alert('Failed to load products: ' + error);
            loadStaticProducts();
        });
}

function loadStaticProducts() {
    const staticProducts = [
        { name: 'Burger', price: 5.99, category: 'food' },
        { name: 'Pizza', price: 8.99, category: 'food' },
        { name: 'Coke', price: 1.99, category: 'drinks' },
        { name: 'Beer', price: 3.99, category: 'drinks' },
        { name: 'Coffee', price: 2.99, category: 'beverages' },
        { name: 'Tea', price: 1.99, category: 'beverages' }
    ];

    const categories = { food: [], drinks: [], beverages: [] };
    staticProducts.forEach(product => {
        categories[product.category].push(product);
    });

    Object.keys(categories).forEach(cat => {
        const container = document.getElementById(cat);
        container.innerHTML = '';
        categories[cat].forEach(product => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'item';
            itemDiv.innerHTML = `
                <img src="images/${product.name.toLowerCase()}.jpg" alt="${product.name}">
                <h3>${product.name}</h3>
                <p>₱${product.price}</p>
                <button class="add-to-cart" data-name="${product.name}" data-price="${product.price}">Add to Cart</button>
            `;
            container.appendChild(itemDiv);
        });
    });

    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', function() {
            const name = this.getAttribute('data-name');
            const price = parseFloat(this.getAttribute('data-price'));
            addToCart({name, price});
            alert(`${name} added to cart!`);
        });
    });
}

let cart = JSON.parse(localStorage.getItem('cart')) || [];

function addToCart(item) {
    cart.push(item);
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartDisplay();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartDisplay();
}

function updateCartDisplay() {
    if (document.getElementById('cart-items')) {
        const cartItemsDiv = document.getElementById('cart-items');
        cartItemsDiv.innerHTML = '';
        cart.forEach((item, index) => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'cart-item';
            itemDiv.innerHTML = `
                <div>
                    <h3>${item.name}</h3>
                    <p>₱${item.price.toFixed(2)}</p>
                </div>
                <button class="delete-btn" onclick="removeFromCart(${index})">Delete</button>
            `;
            cartItemsDiv.appendChild(itemDiv);
        });
        document.getElementById('total-price').textContent = calculateTotal().toFixed(2);
    }
}

if (document.getElementById('cart-items')) {
    updateCartDisplay();
}

if (document.getElementById('checkout-btn')) {
    document.getElementById('checkout-btn').addEventListener('click', function() {
        if (cart.length === 0) {
            alert('Your cart is empty!');
            return;
        }
        window.location.href = 'checkout.html';
    });
}

if (document.querySelector('.checkout-container')) {
    document.getElementById('checkout-total').textContent = calculateTotal().toFixed(2);

    document.getElementById('cash-btn').addEventListener('click', function() {
        document.getElementById('payment-instruction').classList.remove('hidden');
        document.getElementById('instruction-text').textContent = 'Please proceed to the counter to pay with cash.';
        document.getElementById('qr-code').classList.add('hidden');
        document.getElementById('confirm-payment').classList.remove('hidden');
    });

    document.getElementById('gcash-btn').addEventListener('click', function() {
        document.getElementById('payment-instruction').classList.remove('hidden');
        document.getElementById('instruction-text').textContent = 'Scan the QR code below to pay with G-Cash.';
        document.getElementById('qr-code').classList.remove('hidden');
        document.getElementById('confirm-payment').classList.remove('hidden');
    });

    document.getElementById('confirm-payment').addEventListener('click', function() {
        // dito mag Save yung mga order
        const order = {
            id: Date.now(),
            items: cart,
            total: calculateTotal(),
            payment_method: document.getElementById('cash-btn').classList.contains('active') ? 'Cash' : 'G-Cash',
            timestamp: new Date().toISOString()
        };
        let orders = JSON.parse(localStorage.getItem('orders')) || [];
        orders.push(order);
        localStorage.setItem('orders', JSON.stringify(orders));

        // TODO: Deduct inventory from SQLite database
        // For each item in cart, update stock in products table

        // Clear cart
        cart = [];
        localStorage.setItem('cart', JSON.stringify(cart));

        // Dito lalabas ang reciept
        document.getElementById('order-id').textContent = order.id;
        document.getElementById('receipt-total').textContent = order.total.toFixed(2);
        const receiptItemsDiv = document.getElementById('receipt-items');
        receiptItemsDiv.innerHTML = '';
        order.items.forEach(item => {
            const itemDiv = document.createElement('p');
            itemDiv.textContent = `${item.name} - ₱${item.price.toFixed(2)}`;
            receiptItemsDiv.appendChild(itemDiv);
        });
        document.getElementById('payment-instruction').classList.add('hidden');
        document.getElementById('receipt').classList.remove('hidden');
    });
}

function calculateTotal() {
    return cart.reduce((total, item) => total + item.price, 0);
}

function syncOrders() {
    const orders = JSON.parse(localStorage.getItem('orders')) || [];
    if (orders.length === 0) {
        alert('No orders to sync');
        return;
    }
    fetch('../backend/sync.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(orders)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Orders synced successfully');
            localStorage.removeItem('orders');
        } else {
            alert('Sync failed: ' + data.message);
        }
    })
    .catch(error => {
        alert('Sync failed: ' + error);
    });
}