<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\CartItem;
use App\Models\WishlistItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of products
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category', $request->category);
        }

        // Sort functionality
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12);
        $categories = Product::distinct()->pluck('category');

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $request->search ?? '',
            'category' => $request->category ?? '',
            'sort' => $sort,
        ]);
    }

    /**
     * Display a single product
     */
    public function show(Product $product)
    {
        // Get related products (same category)
        $relatedProducts = Product::where('category', $product->category)
                                   ->where('id', '!=', $product->id)
                                   ->limit(4)
                                   ->get();

        return view('products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    /**
     * Display shopping cart
     */
    public function cart()
    {
        return view('products.cart');
    }

    /**
     * Display wishlist
     */
    public function wishlist()
    {
        return view('products.wishlist');
    }

    // ============= Cart Database Methods =============

    /**
     * Add item to cart (database)
     */
    public function addToCartDB(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $userId = Auth::id();
        $productId = $validated['product_id'];
        $quantity = $validated['quantity'];

        // Check if product already in cart
        $cartItem = CartItem::where('user_id', $userId)
                            ->where('product_id', $productId)
                            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
        } else {
            CartItem::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }

        return response()->json(['message' => 'Item added to cart'], 201);
    }

    /**
     * Remove item from cart (database)
     */
    public function removeFromCartDB(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        CartItem::where('user_id', Auth::id())
                ->where('product_id', $validated['product_id'])
                ->delete();

        return response()->json(['message' => 'Item removed from cart']);
    }

    /**
     * Update cart item quantity (database)
     */
    public function updateCartDB(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        CartItem::where('user_id', Auth::id())
                ->where('product_id', $validated['product_id'])
                ->update(['quantity' => $validated['quantity']]);

        return response()->json(['message' => 'Cart updated']);
    }

    /**
     * Get all cart items for logged-in user
     */
    public function getCartDB()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $cartItems = CartItem::where('user_id', Auth::id())
                             ->with('product')
                             ->get()
                             ->map(function ($item) {
                                 return [
                                     'id' => $item->product_id,
                                     'name' => $item->product->name,
                                     'price' => $item->product->price,
                                     'image' => $item->product->image,
                                     'category' => $item->product->category,
                                     'quantity' => $item->quantity,
                                 ];
                             });

        return response()->json($cartItems);
    }

    // ============= Wishlist Database Methods =============

    /**
     * Add item to wishlist (database)
     */
    public function addToWishlistDB(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        WishlistItem::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $validated['product_id'],
        ]);

        return response()->json(['message' => 'Item added to wishlist'], 201);
    }

    /**
     * Remove item from wishlist (database)
     */
    public function removeFromWishlistDB(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        WishlistItem::where('user_id', Auth::id())
                    ->where('product_id', $validated['product_id'])
                    ->delete();

        return response()->json(['message' => 'Item removed from wishlist']);
    }

    /**
     * Get all wishlist items for logged-in user
     */
    public function getWishlistDB()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $wishlistItems = WishlistItem::where('user_id', Auth::id())
                                     ->with('product')
                                     ->get()
                                     ->map(function ($item) {
                                         return [
                                             'id' => $item->product_id,
                                             'name' => $item->product->name,
                                             'price' => $item->product->price,
                                             'image' => $item->product->image,
                                             'category' => $item->product->category,
                                             'stock' => $item->product->stock,
                                         ];
                                     });

        return response()->json($wishlistItems);
    }

    /**
     * Display the checkout page
     */
    public function checkout()
    {
        return view('products.checkout');
    }

    /**
     * Process checkout
     */
    public function processCheckout(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'card_name' => 'required|string|max:255',
            'card_number' => 'required|string|max:20',
            'card_expiry' => 'required|string|max:5',
            'card_cvv' => 'required|string|max:4',
        ]);

        // Here you would typically:
        // 1. Process payment with a payment gateway
        // 2. Create an order in the database
        // 3. Clear the cart
        // 4. Send confirmation email

        // For now, just return success
        return redirect()->route('products.index')
                       ->with('success', 'Order placed successfully! Thank you for your purchase.');
    }
}

