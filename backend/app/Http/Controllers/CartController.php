<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    /**
     * Get user's cart
     */
    public function index()
    {
        $cart = auth()->user()->cart()->with('product')->get();
        
        $cartItems = $cart->map(function ($item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'name' => $item->product->name,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'subtotal' => $item->quantity * $item->price,
                'product' => $item->product,
                'image' => $item->product->image_url
            ];
        });

        $cartTotal = $cartItems->sum('subtotal');
        $cartCount = $cartItems->sum('quantity');

        return response()->json([
            'success' => true,
            'data' => [
                'items' => $cartItems,
                'total' => $cartTotal,
                'count' => $cartCount
            ]
        ]);
    }

    /**
     * Add product to cart
     */
    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $product = Product::findOrFail($request->product_id);

        // Check stock
        if ($product->stock_quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'error' => 'Insufficient stock. Only ' . $product->stock_quantity . ' items available.'
            ], 400);
        }

        // Check if product already in cart
        $cartItem = Cart::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;
            if ($product->stock_quantity < $newQuantity) {
                return response()->json([
                    'success' => false,
                    'error' => 'Insufficient stock. Only ' . $product->stock_quantity . ' items available.'
                ], 400);
            }
            $cartItem->update(['quantity' => $newQuantity]);
            $message = 'Cart updated successfully';
        } else {
            $cartItem = Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'price' => $product->price
            ]);
            $message = 'Product added to cart';
        }

        // Get updated cart count
        $cartCount = auth()->user()->cart()->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'cart_item' => $cartItem,
                'cart_count' => $cartCount
            ]
        ]);
    }

    /**
     * Update cart item quantity
     */
    public function updateCart(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $cartItem = Cart::where('user_id', auth()->id())
            ->findOrFail($id);

        $product = Product::findOrFail($cartItem->product_id);

        if ($product->stock_quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'error' => 'Insufficient stock. Only ' . $product->stock_quantity . ' items available.'
            ], 400);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        // Get updated cart totals
        $cartTotal = auth()->user()->cart()->get()->sum(function($item) {
            return $item->quantity * $item->price;
        });
        $cartCount = auth()->user()->cart()->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully',
            'data' => [
                'cart_item' => $cartItem,
                'cart_total' => $cartTotal,
                'cart_count' => $cartCount
            ]
        ]);
    }

    /**
     * Remove item from cart
     */
    public function removeFromCart($id)
    {
        $cartItem = Cart::where('user_id', auth()->id())
            ->findOrFail($id);
        
        $cartItem->delete();

        // Get updated cart totals
        $cartTotal = auth()->user()->cart()->get()->sum(function($item) {
            return $item->quantity * $item->price;
        });
        $cartCount = auth()->user()->cart()->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart',
            'data' => [
                'cart_total' => $cartTotal,
                'cart_count' => $cartCount
            ]
        ]);
    }

    /**
     * Clear entire cart
     */
    public function clearCart()
    {
        auth()->user()->cart()->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully'
        ]);
    }
}