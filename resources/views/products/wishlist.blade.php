<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist</title>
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
        <h1 style="margin-bottom: 20px;">♥ My Wishlist</h1>

        <div class="wishlist-container">
            <div id="wishlist-grid" class="products-grid"></div>
            <div id="loading-message" style="text-align: center; padding: 40px; color: #666;">Loading wishlist items...</div>
        </div>

        <div id="empty-wishlist" class="empty-state" style="display: none;">
            <h3>Your wishlist is empty</h3>
            <p>Add products to your wishlist to save them for later!</p>
            <a href="{{ route('products.index') }}" class="btn btn-view" style="max-width: 200px; margin: 20px auto;">Browse Products</a>
        </div>
    </div>

    <script>
        // Check if user is authenticated
        const isAuthenticated = {{ Auth::check() ? 'true' : 'false' }};
        
        // Initialize wishlist on page load
        async function initializeWishlist() {
            const loadingMsg = document.getElementById('loading-message');
            
            if (isAuthenticated) {
                // For authenticated users: fetch from API
                try {
                    const response = await fetch('/api/wishlist', {
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        }
                    });
                    
                    if (response.ok) {
                        const wishlistProducts = await response.json();
                        console.log('Wishlist from database:', wishlistProducts);
                        
                        if (loadingMsg) {
                            loadingMsg.style.display = 'none';
                        }
                        
                        if (wishlistProducts.length === 0) {
                            document.querySelector('.wishlist-container').style.display = 'none';
                            document.getElementById('empty-wishlist').style.display = 'block';
                        } else {
                            displayWishlist(wishlistProducts);
                        }
                    }
                } catch (error) {
                    console.error('Error fetching wishlist:', error);
                    if (loadingMsg) {
                        loadingMsg.style.display = 'none';
                    }
                }
            } else {
                // For guest users: use localStorage
                const wishlistProducts = JSON.parse(localStorage.getItem('wishlistProducts')) || {};
                const productIds = Object.keys(wishlistProducts);
                
                console.log('Wishlist Products from localStorage:', wishlistProducts);
                console.log('Product IDs:', productIds);
                
                if (loadingMsg) {
                    loadingMsg.style.display = 'none';
                }
                
                if (productIds.length === 0) {
                    document.querySelector('.wishlist-container').style.display = 'none';
                    document.getElementById('empty-wishlist').style.display = 'block';
                } else {
                    // Display all products
                    displayWishlist(Object.values(wishlistProducts));
                }
            }
            
            updateCounters();
        }

        function displayWishlist(products) {
            const grid = document.getElementById('wishlist-grid');
            grid.innerHTML = '';

            if (products.length === 0) {
                document.querySelector('.wishlist-container').style.display = 'none';
                document.getElementById('empty-wishlist').style.display = 'block';
                return;
            }

            products.forEach(product => {
                const html = `
                    <div class="product-card">
                        <div class="product-image">
                            ${product.image ? `<img src="${product.image}" alt="${product.name}" style="width: 100%; height: 100%; object-fit: cover;">` : `📦 ${product.name}`}
                        </div>
                        <div class="product-info">
                            <div class="product-category">${product.category || 'Uncategorized'}</div>
                            <h3 class="product-name">${product.name}</h3>
                            <div class="product-price">$${Number(product.price).toFixed(2)}</div>
                            <div class="product-stock ${product.stock < 5 ? 'low' : ''}">
                                ${product.stock > 0 ? `Stock: ${product.stock}` : 'Out of Stock'}
                            </div>
                            <div class="product-action">
                                <a href="/products/${product.id}" class="btn btn-view">View Details</a>
                                ${product.stock > 0 ? `<button class="btn btn-cart" onclick="addToCart(${product.id}, '${product.name}')">Add to Cart</button>` : `<button class="btn btn-cart" disabled>Out of Stock</button>`}
                                <button class="btn btn-wishlist active" onclick="removeFromWishlist(${product.id}, '${product.name}')">
                                    <span class="wishlist-icon">♥</span>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                grid.innerHTML += html;
            });
        }

        function removeFromWishlist(productId, productName) {
            if (isAuthenticated) {
                // For authenticated users: remove from database via API
                fetch('/api/wishlist/remove', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                .then(response => {
                    if (response.ok) {
                        showNotification(`Removed ${productName} from wishlist`, 'info');
                        // Reload wishlist
                        initializeWishlist();
                    } else {
                        showNotification('Error removing item from wishlist', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error removing item from wishlist', 'error');
                });
            } else {
                // For guest users: remove from localStorage
                let wishlistProducts = JSON.parse(localStorage.getItem('wishlistProducts')) || {};
                delete wishlistProducts[productId];
                localStorage.setItem('wishlistProducts', JSON.stringify(wishlistProducts));
                showNotification(`Removed ${productName} from wishlist`, 'info');

                const updatedIds = Object.keys(wishlistProducts);
                if (updatedIds.length === 0) {
                    document.querySelector('.wishlist-container').style.display = 'none';
                    document.getElementById('empty-wishlist').style.display = 'block';
                } else {
                    initializeWishlist();
                }
                updateCounters();
            }
        }

        function addToCart(productId, productName) {
            if (isAuthenticated) {
                // For authenticated users: add to cart via API
                // Get product data from the displayed wishlist
                const productElement = document.querySelector(`[data-product-id="${productId}"]`);
                const priceText = productElement ? productElement.querySelector('.product-price').textContent.replace('$', '') : '0';
                const price = parseFloat(priceText) || 0;
                
                fetch('/api/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({ 
                        product_id: productId,
                        quantity: 1
                    })
                })
                .then(response => {
                    if (response.ok) {
                        showNotification(`Added ${productName} to cart`, 'success');
                        updateCounters();
                    } else {
                        showNotification('Error adding item to cart', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error adding item to cart', 'error');
                });
            } else {
                // For guest users: add to localStorage
                let cart = JSON.parse(localStorage.getItem('cart')) || [];
                const wishlistProducts = JSON.parse(localStorage.getItem('wishlistProducts')) || {};
                const existingItem = cart.find(item => item.id === productId);
                
                // Get full product data from wishlist
                const productData = wishlistProducts[productId];
                const price = productData ? productData.price : 0;
                const category = productData ? productData.category : '';
                const image = productData ? productData.image : null;
                
                if (existingItem) {
                    existingItem.quantity += 1;
                    showNotification(`Added another ${productName} to cart`, 'success');
                } else {
                    cart.push({ 
                        id: productId, 
                        name: productName, 
                        price: price,
                        category: category,
                        image: image,
                        quantity: 1 
                    });
                    showNotification(`Added ${productName} to cart`, 'success');
                }
                
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCounters();
            }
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
            initializeWishlist();
            updateCounters();
        });
    </script>
</body>
</html>
