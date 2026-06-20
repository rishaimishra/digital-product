<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Mail;
use App\Mail\PurchaseConfirmation;

class CheckoutController extends Controller
{
    // Render checkout billing form
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('info', 'Your cart is empty. Please add products to checkout.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    // Process payment and open Razorpay overlay
    public function processPayment(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'];
        }

        try {
            // Initialize Razorpay SDK API
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

            // Create Razorpay Order
            $razorpayOrder = $api->order->create([
                'receipt' => 'order_rcptid_' . time(),
                'amount' => $total * 100, // Amount in paise
                'currency' => 'INR',
            ]);

            // Save order as pending in database
            $order = Order::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'items' => $cart,
                'amount' => $total,
                'payment_id' => $razorpayOrder['id'], // Temporarily store Razorpay order ID
                'status' => 'pending',
            ]);

            // Pass payment variables to Razorpay checkout template
            return view('checkout.razorpay', [
                'order' => $order,
                'razorpayOrderId' => $razorpayOrder['id'],
                'amount' => $total * 100,
                'key' => env('RAZORPAY_KEY')
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Razorpay Order Creation Failed: ' . $e->getMessage());
        }
    }

    // Handle payment verification callback
    public function paymentCallback(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id' => 'required|string',
            'razorpay_signature' => 'required|string',
            'our_order_id' => 'required|integer'
        ]);

        try {
            // Verify payment signature
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];
            $api->utility->verifyPaymentSignature($attributes);

            // Fetch pending order
            $order = Order::findOrFail($request->our_order_id);

            // Update status to success and save the actual transaction payment ID
            $order->update([
                'payment_id' => $request->razorpay_payment_id,
                'status' => 'success',
            ]);

            // Trigger Transactional Email
            try {
                Mail::to($order->email)->send(new PurchaseConfirmation($order));
            } catch (\Exception $e) {
                // Log the exception, don't crash the user response flow
                \Log::error("Purchase confirmation email failed to send: " . $e->getMessage());
            }

            // Clear session cart
            session()->forget('cart');

            // Redirect to Success page
            return redirect()->route('checkout.success')->with('success_order_id', $order->id);

        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', 'Payment Signature Verification Failed: ' . $e->getMessage());
        }
    }

    // Render post-checkout success screen
    public function success()
    {
        $orderId = session('success_order_id');

        if (!$orderId) {
            return redirect()->route('home.page');
        }

        $order = Order::findOrFail($orderId);

        return view('checkout.success', compact('order'));
    }
}
