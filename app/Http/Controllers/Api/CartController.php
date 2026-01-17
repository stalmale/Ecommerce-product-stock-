<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addItem(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->first() ?? Cart::create(['user_id' => $user->id]);

        $product = Product::find($request->product_id);

        // Check if item already in cart, merge
        $cartItem = CartItem::where('cart_id', $cart->id)
                            ->where('product_id', $request->product_id)
                            ->first();

        if ($cartItem) {
            $cartItem->update(['qty' => $cartItem->qty + $request->qty]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $request->product_id,
                'qty' => $request->qty,
                'price_at_time' => $product->price,
            ]);
        }

        return response()->json(['message' => 'Item added to cart']);
    }

    public function getCart(Request $request)
    {
        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->first();

        if (!$cart) {
            return response()->json(['items' => [], 'total' => 0]);
        }

        $items = $cart->cartItems()->with('product')->get()->map(function ($item) {
            return [
                'product_id' => $item->product_id,
                'name' => $item->product->name,
                'qty' => $item->qty,
                'price' => $item->price_at_time,
                'subtotal' => $item->qty * $item->price_at_time,
            ];
        });

        $total = $items->sum('subtotal');

        return response()->json(['items' => $items, 'total' => $total]);
    }

    public function updateItem(Request $request, $product_id)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->first();

        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        $cartItem = CartItem::where('cart_id', $cart->id)
                            ->where('product_id', $product_id)
                            ->first();

        if (!$cartItem) {
            return response()->json(['message' => 'Item not in cart'], 404);
        }

        $cartItem->update(['qty' => $request->qty]);

        return response()->json(['message' => 'Item updated']);
    }

    public function removeItem(Request $request, $product_id)
    {
        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->first();

        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product_id)
                ->delete();

        return response()->json(['message' => 'Item removed']);
    }
}
