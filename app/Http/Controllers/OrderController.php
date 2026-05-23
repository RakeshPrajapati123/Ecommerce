<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;   
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmationMail;

class OrderController extends Controller
{

public function store(Request $request)
    {
        // Get cart items
        $cartItems = Cart::where('user_id', Auth::id())
                        ->with('product')
                        ->get();

        // Check if cart is empty
        if ($cartItems->count() == 0) {

            return redirect()->back()
                ->with('error', 'Cart is empty');
        }

        // Calculate total amount
        $totalAmount = 0;

        foreach ($cartItems as $item) {

            $totalAmount +=
                $item->product->price * $item->quantity;
        }

        // Generate unique order number
        $lastOrder = Order::latest()->first();

$newNumber = $lastOrder
    ? $lastOrder->id + 1
    : 1;

$orderNumber = 'ORD-' .
    str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        

        // Create order
        $order = Order::create([

            'user_id' => Auth::id(),

            'order_number' => $orderNumber,

            'invoice_number' => 'INV-' . time(),

            'total_amount' => $totalAmount,

            'discount_amount' => 0,

            'payment_method' => 'COD',

            'payment_status' => 'pending',

            'orderstatus' => 'pending',

            'name' => Auth::user()->name,

            'email' => Auth::user()->email,

            'phone' => $request->phone,

            'address' => $request->address,

            'city' => $request->city,

            'state' => $request->state,

            'pincode' => $request->pincode,
        ]);

        // Create order items
        foreach ($cartItems as $item) {

            OrderItem::create([

                'order_id' => $order->id,

                'product_id' => $item->product_id,

                'price' => $item->product->price,

                'quantity' => $item->quantity,

                'subtotal' =>
                    $item->product->price * $item->quantity,
            ]);
        }

        // Load relationships for email
$order->load('items.product');



Mail::to($order->email)
    ->send(new OrderConfirmationMail($order));

    
        // Clear cart after order placed
        Cart::where('user_id', Auth::id())->delete();

        return redirect()
    ->route('order.confirmation', $order->id);
    }

    public function myOrders()
{
    $orders = Order::where('user_id', Auth::id())
                ->orderBy('id', 'desc')
                ->get();

    return view('orders.my-orders', compact('orders'));
}

public function show($id)
{
    $order = Order::with('items.product')
                ->where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

    return view('orders.show', compact('order'));
}

public function adminOrders()
{
    $orders = Order::latest()->get();

    return view('admin.orders.index', compact('orders'));
}

public function adminShow($id)
{
    $order = Order::with('items.product')
                ->findOrFail($id);

    return view('admin.orders.show', compact('order'));
}

public function updateStatus(Request $request, $id)
{
    $order = Order::findOrFail($id);

    $order->status = $request->status;

    $order->save();

    return redirect()->back()
        ->with('success', 'Order status updated');
}

public function orderConfirmation($id)
{
    $order = Order::with('items.product')
                ->where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

    return view('orders.order-confirmation', compact('order'));
}

}




    
