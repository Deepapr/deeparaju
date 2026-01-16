<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout</title>
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <style>
        .checkout-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .checkout-form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .checkout-form h2 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #e63946;
            padding-bottom: 10px;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .form-section h3 {
            color: #555;
            font-size: 16px;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-row.full {
            grid-template-columns: 1fr;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #e63946;
            box-shadow: 0 0 5px rgba(230, 57, 70, 0.3);
        }

        .order-summary {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 20px;
            height: fit-content;
        }

        .order-summary h2 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #e63946;
            padding-bottom: 10px;
        }

        .order-items {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 20px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 500;
            color: #333;
        }

        .item-qty {
            font-size: 12px;
            color: #999;
        }

        .item-price {
            color: #e63946;
            font-weight: 600;
            text-align: right;
            min-width: 60px;
        }

        .order-summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            color: #666;
        }

        .order-summary-row.total {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            border-top: 2px solid #e63946;
            padding-top: 15px;
            margin-top: 15px;
        }

        .order-summary-row.total span:last-child {
            color: #e63946;
        }

        .btn-place-order {
            width: 100%;
            padding: 14px;
            background: #e63946;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            transition: background 0.3s;
        }

        .btn-place-order:hover {
            background: #c1121f;
        }

        .btn-place-order:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .btn-back {
            display: block;
            width: 100%;
            padding: 12px;
            background: white;
            color: #e63946;
            border: 2px solid #e63946;
            border-radius: 4px;
            font-weight: 600;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background: #e63946;
            color: white;
        }

        .empty-checkout {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .order-summary {
                position: static;
            }
        }
    </style>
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
        <h1 style="margin-bottom: 30px;">💳 Checkout</h1>

        <div id="checkout-content"></div>
    </div>

    <script>
        const isAuthenticated = {{ Auth::check() ? 'true' : 'false' }};

        async function initializeCheckout() {
            let cartItems = [];

            if (isAuthenticated) {
                // Fetch from API for authenticated users
                try {
                    const response = await fetch('/api/cart');
                    if (response.ok) {
                        cartItems = await response.json();
                    }
                } catch (error) {
                    console.error('Error fetching cart:', error);
                }
            } else {
                // Get from localStorage for guests
                cartItems = JSON.parse(localStorage.getItem('cart')) || [];
            }

            if (cartItems.length === 0) {
                displayEmptyCheckout();
                return;
            }

            displayCheckout(cartItems);
            updateCounters();
        }

        function displayEmptyCheckout() {
            const content = document.getElementById('checkout-content');
            content.innerHTML = `
                <div class="empty-checkout">
                    <h3>Your cart is empty</h3>
                    <p>Add some products before checking out</p>
                    <a href="{{ route('products.index') }}" class="btn btn-view" style="max-width: 200px; margin: 20px auto;">Browse Products</a>
                </div>
            `;
        }

        function displayCheckout(cartItems) {
            let subtotal = 0;
            let itemsHtml = '';

            cartItems.forEach(item => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;
                itemsHtml += `
                    <div class="order-item">
                        <div class="item-info">
                            <div class="item-name">${item.name}</div>
                            <div class="item-qty">Qty: ${item.quantity}</div>
                        </div>
                        <div class="item-price">$${itemTotal.toFixed(2)}</div>
                    </div>
                `;
            });

            const shipping = subtotal >= 100 ? 0 : 10;
            const tax = subtotal * 0.1;
            const total = subtotal + shipping + tax;

            const content = document.getElementById('checkout-content');
            content.innerHTML = `
                <div class="checkout-container">
                    <div class="checkout-form">
                        <h2>Shipping Information</h2>
                        <form id="checkout-form">
                            <div class="form-section">
                                <h3>Personal Information</h3>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="first_name">First Name *</label>
                                        <input type="text" id="first_name" name="first_name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="last_name">Last Name *</label>
                                        <input type="text" id="last_name" name="last_name" required>
                                    </div>
                                </div>
                                <div class="form-row full">
                                    <div class="form-group">
                                        <label for="email">Email *</label>
                                        <input type="email" id="email" name="email" required>
                                    </div>
                                </div>
                                <div class="form-row full">
                                    <div class="form-group">
                                        <label for="phone">Phone Number *</label>
                                        <input type="tel" id="phone" name="phone" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3>Shipping Address</h3>
                                <div class="form-row full">
                                    <div class="form-group">
                                        <label for="address">Address *</label>
                                        <input type="text" id="address" name="address" placeholder="Street address" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="city">City *</label>
                                        <input type="text" id="city" name="city" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="state">State/Province *</label>
                                        <input type="text" id="state" name="state" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="zip">ZIP/Postal Code *</label>
                                        <input type="text" id="zip" name="zip" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="country">Country *</label>
                                        <input type="text" id="country" name="country" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3>Payment Information</h3>
                                <div class="form-row full">
                                    <div class="form-group">
                                        <label for="card_name">Name on Card *</label>
                                        <input type="text" id="card_name" name="card_name" required>
                                    </div>
                                </div>
                                <div class="form-row full">
                                    <div class="form-group">
                                        <label for="card_number">Card Number *</label>
                                        <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="card_expiry">Expiry Date *</label>
                                        <input type="text" id="card_expiry" name="card_expiry" placeholder="MM/YY" maxlength="5" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="card_cvv">CVV *</label>
                                        <input type="text" id="card_cvv" name="card_cvv" placeholder="123" maxlength="4" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-place-order">Place Order</button>
                            <a href="{{ route('products.cart') }}" class="btn-back">Back to Cart</a>
                        </form>
                    </div>

                    <div class="order-summary">
                        <h2>Order Summary</h2>
                        <div class="order-items">
                            ${itemsHtml}
                        </div>
                        <div class="order-summary-row">
                            <span>Subtotal:</span>
                            <span>$${subtotal.toFixed(2)}</span>
                        </div>
                        <div class="order-summary-row">
                            <span>Tax (10%):</span>
                            <span>$${tax.toFixed(2)}</span>
                        </div>
                        <div class="order-summary-row">
                            <span>Shipping:</span>
                            <span>${shipping === 0 ? 'Free' : '$' + shipping.toFixed(2)}</span>
                        </div>
                        <div class="order-summary-row total">
                            <span>Total:</span>
                            <span>$${total.toFixed(2)}</span>
                        </div>
                    </div>
                </div>
            `;

            // Add form submission handler
            document.getElementById('checkout-form').addEventListener('submit', handleCheckoutSubmit);
        }

        function handleCheckoutSubmit(e) {
            e.preventDefault();

            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);

            // Format card number (remove spaces)
            data.card_number = data.card_number.replace(/\s/g, '');

            // Submit the form
            fetch('{{ route("products.processCheckout") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                if (response.ok) {
                    // Clear cart
                    if (!isAuthenticated) {
                        localStorage.removeItem('cart');
                    }
                    // Redirect to products page
                    window.location.href = '{{ route("products.index") }}';
                } else {
                    showNotification('Error processing order', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error processing order', 'error');
            });
        }

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification ${type === 'success' ? 'notification-success' : 'notification-error'} show`;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        function updateCounters() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const wishlist = JSON.parse(localStorage.getItem('wishlistProducts')) || {};
            document.getElementById('cart-count').textContent = cart.length;
            document.getElementById('wishlist-count').textContent = Object.keys(wishlist).length;
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', initializeCheckout);
    </script>
</body>
</html>
