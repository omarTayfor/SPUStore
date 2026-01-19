<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Display the cart page
     */
    public function index()
    {
        $cartItems = $this->getCartItems();
        $total = $cartItems->sum('total_price');
        
        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * Add product to cart
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'integer|min:1|max:10'
        ]);

        $productId = $request->product_id;
        $quantity = $request->quantity ?? 1;

        // Check if product exists and is active
        $product = Product::where('id', $productId)->where('is_active', true)->first();
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => __('Product not found or not available')
            ], 404);
        }

        // Get user ID or session ID
        $userId = Auth::id();
        $sessionId = $userId ? null : Session::getId();

        // Check if item already exists in cart
        $cartItem = Cart::where('product_id', $productId)
            ->where(function ($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })
            ->first();

        if ($cartItem) {
            // Update quantity
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            // Create new cart item
            Cart::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }

        // Get updated cart count
        $cartCount = $this->getCartCount();

        return response()->json([
            'success' => true,
            'message' => __('Product added to cart successfully'),
            'cart_count' => $cartCount
        ]);
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        $cartItem = $this->findCartItem($id);
        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => __('Cart item not found')
            ], 404);
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        $cartItems = $this->getCartItems();
        $total = $cartItems->sum('total_price');
        $cartCount = $this->getCartCount();

        return response()->json([
            'success' => true,
            'message' => __('Cart updated successfully'),
            'item_total' => $cartItem->total_price,
            'cart_total' => $total,
            'cart_count' => $cartCount
        ]);
    }

    /**
     * Remove item from cart
     */
    public function remove($id)
    {
        $cartItem = $this->findCartItem($id);
        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => __('Cart item not found')
            ], 404);
        }

        $cartItem->delete();

        $cartItems = $this->getCartItems();
        $total = $cartItems->sum('total_price');
        $cartCount = $this->getCartCount();

        return response()->json([
            'success' => true,
            'message' => __('Item removed from cart'),
            'cart_total' => $total,
            'cart_count' => $cartCount
        ]);
    }

    /**
     * Clear all cart items
     */
    public function clear()
    {
        $userId = Auth::id();
        $sessionId = $userId ? null : Session::getId();

        Cart::where(function ($query) use ($userId, $sessionId) {
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId);
            }
        })->delete();

        return response()->json([
            'success' => true,
            'message' => __('Cart cleared successfully'),
            'cart_count' => 0
        ]);
    }

    /**
     * Get cart count for AJAX
     */
    public function count()
    {
        $count = $this->getCartCount();
        
        return response()->json(['count' => $count]);
    }

    /**
     * Get cart items for current user/session
     */
    private function getCartItems()
    {
        $userId = Auth::id();
        $sessionId = $userId ? null : Session::getId();

        return Cart::with(['product.brand', 'product.model', 'product.images'])
            ->where(function ($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })
            ->get();
    }

    /**
     * Get cart count for current user/session
     */
    private function getCartCount()
    {
        $userId = Auth::id();
        $sessionId = $userId ? null : Session::getId();

        return Cart::where(function ($query) use ($userId, $sessionId) {
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId);
            }
        })->sum('quantity');
    }

    /**
     * Find cart item by ID for current user/session
     */
    private function findCartItem($id)
    {
        $userId = Auth::id();
        $sessionId = $userId ? null : Session::getId();

        return Cart::where('id', $id)
            ->where(function ($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })
            ->first();
    }
}