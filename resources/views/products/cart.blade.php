<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('products.index') }}" class="logo">
                <div class="logo-img">
                    <img src="{{ asset('images/online-store.jpg') }}" alt="EcoShop Logo" style="width:50px; height: 50px;">
                </div>
            </a>
            <div class="nav-links">
                <a href="{{ route('products.index') }}">Products</a>
                <a href="{{ route('products.cart') }}" class="nav-link-with-badge">
                    Cart
                    <span class="badge" id="cart-count">0</span>
                </a>
                <a href="{{ route('products.wishlist') }}" class="nav-link-with-badge">
                    Wishlist
                    <span class="badge" id="wishlist-count">0</span>
                </a>
                <a href="{{ route('auth.login') }}">Login</a>
                <a href="{{ route('auth.signup') }}">Sign Up</a>
            </div>
        </nav>
    </header>

    <div class="container">
        <h1 style="margin-bottom: 20px;">🛒 Shopping Cart</h1>

        <div class="cart-container">
            <div class="cart-items">
                <div id="cart-list"></div>
            </div>

            <div class="cart-summary">
                <div class="summary-card">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span id="subtotal">$0.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span id="shipping">$0.00</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span id="total">$0.00</span>
                    </div>
                    <a href="{{ route('products.checkout') }}" class="btn-checkout" style="display: inline-block; width: 100%; text-align: center; text-decoration: none;">Proceed to Checkout</a>
                    <a href="{{ route('products.index') }}" class="btn-continue-shopping">Continue Shopping</a>
                </div>
            </div>
        </div>

        <div id="empty-cart" class="empty-state" style="display: none;">
            <h3>Your cart is empty</h3>
            <p>Add some products to get started!</p>
            <a href="{{ route('products.index') }}" class="btn btn-view" style="max-width: 200px; margin: 20px auto;">Browse Products</a>
        </div>
    </div>

    <script>
        // Initialize cart on page load
        async function initializeCart() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            
            if (cart.length === 0) {
                document.querySelector('.cart-container').style.display = 'none';
                document.getElementById('empty-cart').style.display = 'block';
                return;
            }

            displayCart();
        }

        function displayCart() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const cartList = document.getElementById('cart-list');
            cartList.innerHTML = '';

            if (cart.length === 0) {
                cartList.innerHTML = '<p style="text-align: center; color: #999;">Your cart is empty</p>';
                return;
            }

            let html = '<div class="cart-items-list">';
            let subtotal = 0;

            cart.forEach((item, index) => {
                // Use stored price or fallback
                const price = item.price || 0;
                const itemTotal = price * item.quantity;
                subtotal += itemTotal;

                // Build product image HTML
                const imageHtml = item.image 
                    ? `<img src="${item.image}" alt="${item.name}" style="width: 100%; height: 100%; object-fit: cover;">`
                    : `<span style="font-size: 24px;">📦</span>`;

                html += `
                    <div class="cart-item">
                        <div class="item-image">
                            ${imageHtml}
                        </div>
                        <div class="item-info">
                            ${item.category ? `<p class="item-category">${item.category}</p>` : ''}
                            <h3>${item.name}</h3>
                            <p class="item-price">$${price.toFixed(2)}</p>
                        </div>
                        <div class="item-quantity">
                            <button onclick="updateQuantity(${index}, -1)" class="qty-btn">−</button>
                            <input type="number" value="${item.quantity}" onchange="updateQuantity(${index}, this.value - ${item.quantity})" class="qty-input" min="1">
                            <button onclick="updateQuantity(${index}, 1)" class="qty-btn">+</button>
                        </div>
                        <div class="item-total">
                            $${itemTotal.toFixed(2)}
                        </div>
                        <button onclick="removeFromCart(${index})" class="btn-remove">Remove</button>
                    </div>
                `;
            });

            html += '</div>';
            cartList.innerHTML = html;

            // Update summary
            const shipping = subtotal > 100 ? 0 : 10;
            const total = subtotal + shipping;

            document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('shipping').textContent = shipping === 0 ? 'FREE' : `$${shipping.toFixed(2)}`;
            document.getElementById('total').textContent = `$${total.toFixed(2)}`;
        }

        function updateQuantity(index, change) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const newQuantity = Math.max(1, parseInt(change) || 1);
            cart[index].quantity = newQuantity;
            localStorage.setItem('cart', JSON.stringify(cart));
            displayCart();
            updateCounters();
            showNotification(`Updated quantity for ${cart[index].name}`, 'info');
        }

        function removeFromCart(index) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const itemName = cart[index].name;
            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            
            if (cart.length === 0) {
                document.querySelector('.cart-container').style.display = 'none';
                document.getElementById('empty-cart').style.display = 'block';
            } else {
                displayCart();
            }
            
            updateCounters();
            showNotification(`Removed ${itemName} from cart`, 'info');
        }

        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.classList.add('show');
            }, 10);

            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Update counters
        function updateCounters() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const wishlistProducts = JSON.parse(localStorage.getItem('wishlistProducts')) || {};
            
            const cartCount = cart.reduce((sum, item) => sum + item.quantity, 0);
            const wishlistCount = Object.keys(wishlistProducts).length;
            
            const cartCountEl = document.getElementById('cart-count');
            const wishlistCountEl = document.getElementById('wishlist-count');
            
            if (cartCountEl) {
                cartCountEl.textContent = cartCount;
                cartCountEl.style.display = cartCount > 0 ? 'inline-block' : 'none';
            }
            
            if (wishlistCountEl) {
                wishlistCountEl.textContent = wishlistCount;
                wishlistCountEl.style.display = wishlistCount > 0 ? 'inline-block' : 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            initializeCart();
            updateCounters();
        });
    </script>
</body>
</html>
