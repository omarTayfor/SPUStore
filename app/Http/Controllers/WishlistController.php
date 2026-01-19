<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Display the wishlist page
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('message', __('Please login to view your wishlist'));
        }

        $wishlistItems = Wishlist::with(['product.brand', 'product.model', 'product.images'])
            ->where('user_id', Auth::id())
            ->get();

        return view('wishlist.index', compact('wishlistItems'));
    }

    /**
     * Add product to wishlist
     */
    public function add(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => __('Please login to add items to wishlist'),
                'redirect' => route('login')
            ], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $productId = $request->product_id;
        $userId = Auth::id();

        // Check if product exists and is active
        $product = Product::where('id', $productId)->where('is_active', true)->first();
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => __('Product not found or not available')
            ], 404);
        }

        // Check if item already exists in wishlist
        $existingItem = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existingItem) {
            return response()->json([
                'success' => false,
                'message' => __('Product already in wishlist')
            ]);
        }

        // Add to wishlist
        Wishlist::create([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);

        $wishlistCount = $this->getWishlistCount();

        return response()->json([
            'success' => true,
            'message' => __('Product added to wishlist successfully'),
            'wishlist_count' => $wishlistCount
        ]);
    }

    /**
     * Toggle product in wishlist (add if not exists, remove if exists)
     */
    public function toggle(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => __('Please login to manage wishlist'),
                'redirect' => route('login')
            ], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $productId = $request->product_id;
        $userId = Auth::id();

        // Check if product exists and is active
        $product = Product::where('id', $productId)->where('is_active', true)->first();
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => __('Product not found or not available')
            ], 404);
        }

        // Check if item already exists in wishlist
        $existingItem = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existingItem) {
            // Remove from wishlist
            $existingItem->delete();
            $wishlistCount = $this->getWishlistCount();

            return response()->json([
                'success' => true,
                'added' => false,
                'message' => __('Product removed from wishlist'),
                'wishlist_count' => $wishlistCount
            ]);
        } else {
            // Add to wishlist
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);

            $wishlistCount = $this->getWishlistCount();

            return response()->json([
                'success' => true,
                'added' => true,
                'message' => __('Product added to wishlist'),
                'wishlist_count' => $wishlistCount
            ]);
        }
    }

    /**
     * Remove product from wishlist
     */
    public function remove($id)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => __('Please login to manage wishlist')
            ], 401);
        }

        $wishlistItem = Wishlist::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$wishlistItem) {
            return response()->json([
                'success' => false,
                'message' => __('Wishlist item not found')
            ], 404);
        }

        $wishlistItem->delete();

        $wishlistCount = $this->getWishlistCount();

        return response()->json([
            'success' => true,
            'message' => __('Item removed from wishlist'),
            'wishlist_count' => $wishlistCount
        ]);
    }

    /**
     * Remove product from wishlist by product ID
     */
    public function removeByProduct(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => __('Please login to manage wishlist')
            ], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $wishlistItem = Wishlist::where('product_id', $request->product_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$wishlistItem) {
            return response()->json([
                'success' => false,
                'message' => __('Product not in wishlist')
            ]);
        }

        $wishlistItem->delete();

        $wishlistCount = $this->getWishlistCount();

        return response()->json([
            'success' => true,
            'message' => __('Item removed from wishlist'),
            'wishlist_count' => $wishlistCount
        ]);
    }

    /**
     * Clear all wishlist items
     */
    public function clear()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => __('Please login to manage wishlist')
            ], 401);
        }

        Wishlist::where('user_id', Auth::id())->delete();

        return response()->json([
            'success' => true,
            'message' => __('Wishlist cleared successfully'),
            'wishlist_count' => 0
        ]);
    }

    /**
     * Get wishlist count for AJAX
     */
    public function count()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }

        $count = $this->getWishlistCount();
        
        return response()->json(['count' => $count]);
    }

    /**
     * Check if product is in wishlist
     */
    public function check(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['in_wishlist' => false]);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $inWishlist = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->exists();

        return response()->json(['in_wishlist' => $inWishlist]);
    }

    /**
     * Get wishlist count for current user
     */
    private function getWishlistCount()
    {
        if (!Auth::check()) {
            return 0;
        }

        return Wishlist::where('user_id', Auth::id())->count();
    }
}