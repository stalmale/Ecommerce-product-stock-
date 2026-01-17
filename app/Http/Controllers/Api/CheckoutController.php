<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        $user = $request->user();
        $cart = $user->cart;

        if (!$cart) {
            return response()->json(['message' => 'Cart is empty'], 400);
        }

        $items = $cart->cartItems()->with('product')->get();

        DB::beginTransaction();
        try {
            foreach ($items as $item) {
                $product = $item->product;
                if ($product->stock < $item->qty) {
                    DB::rollBack();
                    return response()->json(['message' => 'Insufficient stock for ' . $product->name], 400);
                }
                $product->decrement('stock', $item->qty);
            }

            // Clear cart
            CartItem::where('cart_id', $cart->id)->delete();

            DB::commit();
            return response()->json(['message' => 'Checkout successful']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Checkout failed'], 500);
        }
    }
}
