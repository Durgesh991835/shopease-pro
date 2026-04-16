<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * Get user's orders
     */
    public function index()
    {
        $orders = auth()->user()->orders()
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    /**
     * Create new order
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'shipping_address' => 'required|string',
            'phone' => 'required|string',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $cart = auth()->user()->cart()->with('product')->get();

        if ($cart->isEmpty()) {
            return response()->json([
                'success' => false,
                'error' => 'Cart is empty'
            ], 400);
        }

        // Check stock availability
        foreach ($cart as $item) {
            if ($item->product->stock_quantity < $item->quantity) {
                return response()->json([
                    'success' => false,
                    'error' => "Insufficient stock for {$item->product->name}. Available: {$item->product->stock_quantity}"
                ], 400);
            }
        }

        $subtotal = $cart->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        $tax = $subtotal * 0.18; // 18% GST
        $shippingCost = 50; // Fixed shipping cost
        $total = $subtotal + $tax + $shippingCost;

        DB::beginTransaction();

        try {
            $order = Order::create([
                'user_id' => auth()->id(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'shipping_address' => $request->shipping_address,
                'billing_address' => $request->shipping_address,
                'phone' => $request->phone,
                'notes' => $request->notes,
                'status' => 'pending',
                'payment_status' => 'pending'
            ]);

            // Create order items and update stock
            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price
                ]);

                // Update stock
                $product = $item->product;
                $product->decrement('stock_quantity', $item->quantity);
            }

            // Clear cart
            auth()->user()->cart()->delete();

            DB::commit();

            // Send email notification (optional - implement if mail is configured)
            try {
                Mail::send([], [], function ($message) use ($order) {
                    $message->to($order->user->email)
                        ->subject('Order Confirmation - ' . $order->order_number)
                        ->setBody("Thank you for your order! Your order #{$order->order_number} has been placed successfully.\n\nTotal Amount: ₹{$order->total}\n\nWe'll notify you once the order is shipped.");
                });
            } catch (\Exception $e) {
                // Log email error but don't break the flow
                \Log::error('Email sending failed: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => [
                    'order' => $order->load('items.product'),
                    'payment_url' => route('payment.initiate', $order->id)
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'error' => 'Failed to create order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get single order details
     */
    public function show($id)
    {
        $order = auth()->user()->orders()
            ->with(['items.product', 'payment'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    /**
     * Update order status (Admin)
     */
    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,paid,shipped,delivered,cancelled'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $order = Order::findOrFail($id);
        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        // Send status update email
        try {
            Mail::send([], [], function ($message) use ($order) {
                $message->to($order->user->email)
                    ->subject('Order Status Update - ' . $order->order_number)
                    ->setBody("Your order #{$order->order_number} status has been updated to: " . strtoupper($order->status));
            });
        } catch (\Exception $e) {
            \Log::error('Email sending failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully',
            'data' => $order
        ]);
    }

    /**
     * Cancel order (User)
     */
    public function cancel($id)
    {
        $order = auth()->user()->orders()->findOrFail($id);
        
        if (!in_array($order->status, ['pending', 'paid'])) {
            return response()->json([
                'success' => false,
                'error' => 'Order cannot be cancelled at this stage'
            ], 400);
        }

        $order->update(['status' => 'cancelled']);

        // Restore stock
        foreach ($order->items as $item) {
            $item->product->increment('stock_quantity', $item->quantity);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order cancelled successfully'
        ]);
    }
}