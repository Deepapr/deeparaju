<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('products.index') }}" class="logo">
                <div class="logo-img">
                    <img src="{{ asset('images/online-store.jpg') }}" alt="EcoShop Logo" style="width:50px; height: 50px;">
                </div>
                <!-- <span>Online Shop</span> -->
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
        <h1 style="margin-bottom: 20px;">Our Products</h1>

        <div class="filters">
            <form method="GET" action="{{ route('products.index') }}" style="display: flex; gap: 15px; flex-wrap: wrap; width: 100%; align-items: center;">
                <div class="filter-group">
                    <label for="search">Search:</label>
                    <input type="text" id="search" name="search" placeholder="Product name..." value="{{ $search }}">
                </div>

                <div class="filter-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label for="sort">Sort:</label>
                    <select id="sort" name="sort">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="price_low" {{ $sort === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ $sort === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>

                <button type="submit" class="filter-btn">Filter</button>
            </form>
        </div>

        @if($products->count() > 0)
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card">
                        <div class="product-image">
                            @if($product->image)
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                📦 {{ $product->name }}
                            @endif
                        </div>
                        <div class="product-info">
                            <div class="product-category">{{ $product->category ?? 'Uncategorized' }}</div>
                            <h3 class="product-name">{{ $product->name }}</h3>
                            <div class="product-price">${{ number_format($product->price, 2) }}</div>
                            <div class="product-stock {{ $product->stock < 5 ? 'low' : '' }}">
                                @if($product->stock > 0)
                                    Stock: {{ $product->stock }}
                                @else
                                    Out of Stock
                                @endif
                            </div>
                            <div class="product-action">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-view">View Details</a>
                                @if($product->stock > 0)
                                    <button class="btn btn-cart" onclick="addToCart({{ $product->id }}, '{{ $product->name }}')">Add to Cart</button>
                                @else
                                    <button class="btn btn-cart" disabled>Out of Stock</button>
                                @endif
                                <button class="btn btn-wishlist" onclick="toggleWishlist({{ $product->id }}, '{{ $product->name }}')">
                                    <span class="wishlist-icon">♡</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination">
                {{ $products->links() }}
            </div>
        @else
            <div class="no-products">
                <h3>No Products Found</h3>
                <p>Try adjusting your filters or search term.</p>
            </div>
        @endif
    </div>

    <script>
        // Update cart and wishlist counters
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

        // Initialize wishlist from localStorage
        function initializeWishlist() {
            const wishlistProducts = JSON.parse(localStorage.getItem('wishlistProducts')) || {};
            Object.keys(wishlistProducts).forEach(productId => {
                const btn = document.querySelector(`button[onclick*="toggleWishlist(${productId}"]`);
                if (btn) {
                    btn.classList.add('active');
                    btn.querySelector('.wishlist-icon').textContent = '♥';
                }
            });
            updateCounters();
        }

        // Toggle wishlist
        function toggleWishlist(productId, productName) {
            let wishlistProducts = JSON.parse(localStorage.getItem('wishlistProducts')) || {};
            const button = event.target.closest('.btn-wishlist');
            const card = button.closest('.product-card');
            
            if (wishlistProducts[productId]) {
                delete wishlistProducts[productId];
                button.classList.remove('active');
                button.querySelector('.wishlist-icon').textContent = '♡';
                showNotification(`Removed ${productName} from wishlist`, 'info');
            } else {
                // Get product details from the card
                const priceText = card.querySelector('.product-price').textContent.replace('$', '');
                const stockText = card.querySelector('.product-stock').textContent;
                const category = card.querySelector('.product-category').textContent;
                const imageElement = card.querySelector('.product-image img');
                const image = imageElement ? imageElement.src : null;
                
                wishlistProducts[productId] = {
                    id: productId,
                    name: productName,
                    price: parseFloat(priceText),
                    stock: parseInt(stockText.match(/\d+/) ? stockText.match(/\d+/)[0] : 0),
                    category: category,
                    image: image
                };
                
                button.classList.add('active');
                button.querySelector('.wishlist-icon').textContent = '♥';
                showNotification(`Added ${productName} to wishlist`, 'success');
            }
            
            localStorage.setItem('wishlistProducts', JSON.stringify(wishlistProducts));
            updateCounters();
        }

        // Add to cart
        function addToCart(productId, productName) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const existingItem = cart.find(item => item.id === productId);
            
            // Get the price and other details from the product card
            let price = 0;
            let category = '';
            let image = null;
            
            try {
                // Find the button that was clicked
                const button = event ? event.target.closest('.btn-cart') : document.querySelector(`.btn-cart[onclick*="addToCart(${productId}"]`);
                if (button) {
                    const card = button.closest('.product-card');
                    if (card) {
                        // Get price
                        const priceElement = card.querySelector('.product-price');
                        if (priceElement) {
                            const priceText = priceElement.textContent.replace('$', '').trim();
                            price = parseFloat(priceText) || 0;
                        }
                        
                        // Get category
                        const categoryElement = card.querySelector('.product-category');
                        if (categoryElement) {
                            category = categoryElement.textContent.trim();
                        }
                        
                        // Get image
                        const imageElement = card.querySelector('.product-image img');
                        if (imageElement) {
                            image = imageElement.src;
                        }
                    }
                }
            } catch (error) {
                console.error('Error extracting product details:', error);
            }
            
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
            console.log('Cart after adding:', JSON.parse(localStorage.getItem('cart')));
            updateCounters();

        }

        // Show notification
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

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', initializeWishlist);
    </script>
</body>
</html>
