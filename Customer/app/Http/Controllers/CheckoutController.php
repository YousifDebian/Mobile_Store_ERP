<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = 0;
        $totalItems = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $totalItems += $item['quantity'];
        }

        return view('checkout.index', compact('cart', 'subtotal', 'totalItems'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Validate stock before proceeding
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if (!$product || $product->quantity < $item['quantity']) {
                return redirect()->route('cart.index')->with('error', 'Product ' . $item['name'] . ' does not have enough stock.');
            }
        }

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $totalItems = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
                $totalItems += $item['quantity'];
            }

            // Create Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_status' => 'Pending',
                'total_price' => $subtotal,
                'total_amount' => (string) $totalItems, // Assuming total_amount means total items based on schema
                'order_date' => now(),
            ]);

            // Create Order Items & Update Stock
            foreach ($cart as $id => $item) {
                OrderItem::create([
                    'order_id' => $order->order_id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price_at_time' => $item['price']
                ]);

                // Decrease stock
                Product::where('product_id', $id)->decrement('quantity', $item['quantity']);
            }

            DB::commit();

            // Clear session cart
            session()->forget('cart');

            return redirect()->route('checkout.success', ['order' => $order->order_id])
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function success(Request $request, $orderId)
    {
        // Ideally we should verify if this order belongs to the logged in user
        $order = Order::where('order_id', $orderId)->where('user_id', Auth::id())->firstOrFail();
        return view('checkout.success', compact('order'));
    }
}
