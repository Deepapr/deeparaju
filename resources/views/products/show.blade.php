<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            transition: opacity 0.3s;
        }

        .nav-links a:hover {
            opacity: 0.8;
        }

        .breadcrumb {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
            font-size: 14px;
        }

        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .product-detail {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 60px;
        }

        .product-image {
            width: 100%;
            height: 500px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-details {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .product-category {
            color: #999;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .product-name {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #333;
        }

        .product-rating {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            align-items: center;
        }

        .stars {
            color: #ffc107;
            font-size: 18px;
        }

        .rating-count {
            color: #999;
            font-size: 14px;
        }

        .product-price {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }

        .product-original-price {
            text-decoration: line-through;
            color: #999;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .product-description {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-left: 4px solid #667eea;
            border-radius: 4px;
        }

        .product-specs {
            margin-bottom: 30px;
        }

        .specs-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .spec-item {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .spec-label {
            font-weight: 600;
            width: 120px;
            color: #555;
        }

        .spec-value {
            color: #333;
        }

        .product-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: fit-content;
        }

        .qty-btn {
            padding: 10px 15px;
            background: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }

        .qty-btn:hover {
            background: #f0f0f0;
        }

        .qty-input {
            width: 50px;
            text-align: center;
            border: none;
            border-left: 1px solid #ddd;
            border-right: 1px solid #ddd;
            padding: 5px 0;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s, transform 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-add-cart {
            background: #4CAF50;
            color: white;
            flex: 1;
            min-width: 200px;
        }

        .btn-add-cart:hover {
            background: #45a049;
            transform: translateY(-2px);
        }

        .btn-add-cart:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .btn-wishlist {
            background: #f0f0f0;
            color: #333;
            padding: 15px 25px;
        }

        .btn-wishlist:hover {
            background: #e0e0e0;
        }

        .stock-status {
            font-size: 16px;
            font-weight: 600;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
        }

        .stock-available {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .stock-low {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .stock-out {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .related-products {
            margin-top: 80px;
            padding-top: 40px;
            border-top: 2px solid #eee;
        }

        .section-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 30px;
            color: #333;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .related-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .related-card:hover {
            transform: translateY(-5px);
        }

        .related-image {
            width: 100%;
            height: 150px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .related-info {
            padding: 15px;
        }

        .related-name {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .related-price {
            color: #667eea;
            font-weight: 600;
            font-size: 16px;
        }

        .related-link {
            display: block;
            text-decoration: none;
            color: inherit;
        }

        @media (max-width: 768px) {
            .product-detail {
                grid-template-columns: 1fr;
                padding: 20px;
            }

            .product-image {
                height: 300px;
            }

            .product-name {
                font-size: 24px;
            }

            .product-price {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">🛍️ EcoShop</div>
            <div class="nav-links">
                <a href="{{ route('products.index') }}">Products</a>
                <a href="{{ route('auth.login') }}">Login</a>
                <a href="{{ route('auth.signup') }}">Sign Up</a>
            </div>
        </nav>
    </header>

    <div class="breadcrumb">
        <a href="{{ route('products.index') }}">Products</a> / 
        @if($product->category)
            <a href="{{ route('products.index') }}?category={{ urlencode($product->category) }}">{{ $product->category }}</a> /
        @endif
        <span>{{ $product->name }}</span>
    </div>

    <div class="container">
        <div class="product-detail">
            <div class="product-image">
                @if($product->image)
                    <img src="{{ $product->image }}" alt="{{ $product->name }}">
                @else
                    📦 {{ $product->name }}
                @endif
            </div>

            <div class="product-details">
                <div class="product-category">{{ $product->category ?? 'Uncategorized' }}</div>
                <h1 class="product-name">{{ $product->name }}</h1>

                <div class="product-rating">
                    <div class="stars">★★★★★</div>
                    <div class="rating-count">(245 reviews)</div>
                </div>

                <div class="product-price">${{ number_format($product->price, 2) }}</div>

                <div class="product-description">
                    {{ $product->description ?? 'No description available.' }}
                </div>

                <div class="product-specs">
                    <div class="specs-title">Product Details</div>
                    <div class="spec-item">
                        <span class="spec-label">SKU:</span>
                        <span class="spec-value">PRD-{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Category:</span>
                        <span class="spec-value">{{ $product->category ?? 'Uncategorized' }}</span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Availability:</span>
                        <span class="spec-value">
                            @if($product->stock > 0)
                                In Stock ({{ $product->stock }} available)
                            @else
                                Out of Stock
                            @endif
                        </span>
                    </div>
                </div>

                @if($product->stock > 0)
                    <div class="stock-status stock-available">
                        ✓ In Stock - Free Shipping on Orders Over $50
                    </div>
                @elseif($product->stock > 0 && $product->stock < 5)
                    <div class="stock-status stock-low">
                        ⚠ Only {{ $product->stock }} left in stock - Order soon!
                    </div>
                @else
                    <div class="stock-status stock-out">
                        ✗ Out of Stock
                    </div>
                @endif

                <div class="product-actions">
                    @if($product->stock > 0)
                        <div class="quantity-selector">
                            <button class="qty-btn">−</button>
                            <input type="number" class="qty-input" value="1" min="1" max="{{ $product->stock }}">
                            <button class="qty-btn">+</button>
                        </div>
                        <button class="btn btn-add-cart">🛒 Add to Cart</button>
                    @else
                        <button class="btn btn-add-cart" disabled>Out of Stock</button>
                    @endif
                    <button class="btn btn-wishlist">♡ Add to Wishlist</button>
                </div>

                <div style="padding: 20px; background: #f9f9f9; border-radius: 4px; margin-top: 20px;">
                    <p style="color: #666; font-size: 14px; line-height: 1.6;">
                        <strong>🚚 Shipping:</strong> Free shipping on orders over $50. Standard delivery in 3-5 business days.<br>
                        <strong>🔄 Returns:</strong> 30-day return policy for unused items.<br>
                        <strong>💳 Payment:</strong> Secure payment with major credit cards and digital wallets.
                    </p>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
            <div class="related-products">
                <h2 class="section-title">Related Products</h2>
                <div class="related-grid">
                    @foreach($relatedProducts as $related)
                        <a href="{{ route('products.show', $related) }}" class="related-link">
                            <div class="related-card">
                                <div class="related-image">
                                    @if($related->image)
                                        <img src="{{ $related->image }}" alt="{{ $related->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        📦
                                    @endif
                                </div>
                                <div class="related-info">
                                    <div class="related-name">{{ $related->name }}</div>
                                    <div class="related-price">${{ number_format($related->price, 2) }}</div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</body>
</html>
