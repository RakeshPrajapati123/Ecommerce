<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // 🛒 Add to Cart
    public function add($id)
{
    $product = Product::findOrFail($id);

    $cartItem = Cart::where('user_id', Auth::id())
                    ->where('product_id', $id)
                    ->first();

    if ($cartItem) {

        $cartItem->quantity += 1;
        $cartItem->save();

    } else {

        Cart::create([
            'user_id' => Auth::id(),
            'product_id' => $id,
            'quantity' => 1
        ]);
    }

    
        return redirect()->route('cart.index')
        ->with('success', 'Product added to cart');
}

    // 📄 View Cart
    public function index()
{
    $cartItems = Cart::with('product')
                    ->where('user_id', Auth::id())
                    ->get();

    return view('cart.index', compact('cartItems'));
}

    
    public function remove($id)
{
    Cart::where('user_id', Auth::id())
        ->where('product_id', $id)
        ->delete();

    return redirect()->back()
        ->with('success', 'Item removed');
}

}
