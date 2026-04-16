<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
// Comment out Razorpay for now
// use Razorpay\Api\Api;

class PaymentController extends Controller
{
    private $razorpay;

    public function __construct()
    {
        // Comment out Razorpay initialization
        // $this->razorpay = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
    }

    /**
     * Create Razorpay order
     */
    public function createOrder(Request $request)
    {
        // Return a mock response for testing
        return response()->json([
            'success' => true,
            'message' => 'Payment integration coming soon',
            'data' => [
                'order_id' => 'mock_order_' . uniqid(),
                'amount' => 100,
                'currency' => 'INR',
                'key' => 'mock_key'
            ]
        ]);
        
        /* Original code - uncomment when Razorpay is installed
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $order = Order::where('user_id', auth()->id())
            ->findOrFail($request->order_id);

        if ($order->payment_status === 'completed') {
            return response()->json([
                'success' => false,
                'error' => 'Order already paid'
            ], 400);
        }

        try {
            $razorpayOrder = $this->razorpay->order->create([
                'receipt' => $order->order_number,
                'amount' => $order->total * 100,
                'currency' => 'INR',
                'payment_capture' => 1
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'order_id' => $razorpayOrder['id'],
                    'amount' => $razorpayOrder['amount'],
                    'currency' => $razorpayOrder['currency'],
                    'key' => env('RAZORPAY_KEY'),
                    'order_number' => $order->order_number
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to create payment order: ' . $e->getMessage()
            ], 500);
        }
        */
    }

    /**
     * Verify Razorpay payment
     */
    public function verifyPayment(Request $request)
    {
        // Return mock success for testing
        return response()->json([
            'success' => true,
            'message' => 'Payment verified successfully (mock)',
            'data' => [
                'order' => Order::find($request->order_id),
                'redirect_url' => '/orders/' . $request->order_id
            ]
        ]);
        
        /* Original code - uncomment when Razorpay is installed
        $validator = Validator::make($request->all(), [
            'order_id' => 'required',
            'payment_id' => 'required',
            'signature' => 'required',
            'order_number' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $attributes = [
                'razorpay_order_id' => $request->order_id,
                'razorpay_payment_id' => $request->payment_id,
                'razorpay_signature' => $request->signature
            ];

            $this->razorpay->utility->verifyPaymentSignature($attributes);

            $order = Order::where('order_number', $request->order_number)->firstOrFail();

            $existingPayment = Payment::where('order_id', $order->id)->first();
            if ($existingPayment) {
                return response()->json([
                    'success' => true,
                    'message' => 'Payment already verified'
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'transaction_id' => $request->payment_id,
                'amount' => $order->total,
                'payment_method' => 'razorpay',
                'status' => 'success',
                'payment_response' => $request->all()
            ]);

            $order->update([
                'status' => 'paid',
                'payment_status' => 'completed'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment verified successfully',
                'data' => [
                    'order' => $order,
                    'redirect_url' => '/orders/' . $order->id
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Payment verification failed: ' . $e->getMessage()
            ], 400);
        }
        */
    }

    /**
     * Get payment status
     */
    public function getPaymentStatus($orderId)
    {
        $order = Order::where('user_id', auth()->id())
            ->findOrFail($orderId);
        
        $payment = Payment::where('order_id', $order->id)->first();

        return response()->json([
            'success' => true,
            'data' => [
                'order_status' => $order->status,
                'payment_status' => $order->payment_status,
                'payment_details' => $payment
            ]
        ]);
    }
}