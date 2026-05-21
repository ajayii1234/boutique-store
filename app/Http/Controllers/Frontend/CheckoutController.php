<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Order;
use App\Models\Payment;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (count($cart) < 1) {

            return redirect('/')
                ->with('error', 'Cart is empty');
        }

        return view('frontend.checkout', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'customer_email' => 'required|email',
            'customer_phone' => 'required',
            'customer_address' => 'required',
        ]);

        $cart = session()->get('cart', []);

        if (count($cart) < 1) {

            return redirect('/')
                ->with('error', 'Cart is empty');
        }

        $subtotal = 0;

        foreach ($cart as $item) {

            $subtotal += $item['price'] * $item['quantity'];
        }

        $deliveryFee = 0;

        $totalAmount = $subtotal + $deliveryFee;

        /*
        |--------------------------------------------------------------------------
        | CREATE ORDER
        |--------------------------------------------------------------------------
        */

        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'total_amount' => $totalAmount,
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        /*
        |--------------------------------------------------------------------------
        | SAVE ORDER ITEMS
        |--------------------------------------------------------------------------
        */

        foreach ($cart as $item) {

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['price'] * $item['quantity'],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | INITIALIZE PAYSTACK PAYMENT
        |--------------------------------------------------------------------------
        */

        $reference = 'PAY-' . strtoupper(Str::random(10));

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'paystack',
            'transaction_reference' => $reference,
            'amount' => $totalAmount,
            'status' => 'pending',
        ]);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('PAYSTACK_SECRET_KEY'),
            'Cache-Control' => 'no-cache',
        ])->post('https://api.paystack.co/transaction/initialize', [
            'email' => $request->customer_email,
            'amount' => $totalAmount * 100,
            'reference' => $reference,
            'callback_url' => route('payment.callback'),
        ]);

        $responseData = $response->json();

        if (!$responseData['status']) {

            return redirect('/checkout')
                ->with('error', 'Unable to initialize payment');
        }

        session([
            'checkout_order_id' => $order->id,
        ]);

        return redirect($responseData['data']['authorization_url']);
    }

    public function callback(Request $request)
    {
        $reference = $request->reference;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('PAYSTACK_SECRET_KEY'),
        ])->get(
            "https://api.paystack.co/transaction/verify/{$reference}"
        );

        $responseData = $response->json();

        if (!$responseData['status']) {

            return redirect('/cart')
                ->with('error', 'Payment verification failed');
        }

        $paymentData = $responseData['data'];

        $payment = Payment::where(
            'transaction_reference',
            $reference
        )->first();

        if (!$payment) {

            return redirect('/cart')
                ->with('error', 'Payment record not found');
        }

        $order = Order::find($payment->order_id);

        if ($paymentData['status'] == 'success') {

            $payment->update([
                'status' => 'success',
            ]);

            $order->update([
                'payment_status' => 'paid',
                'order_status' => 'processing',
            ]);

            // Clear Cart
            session()->forget('cart');

            return redirect('/')
                ->with('success', 'Payment successful!');
        }

        return redirect('/cart')
            ->with('error', 'Payment failed');
    }
}