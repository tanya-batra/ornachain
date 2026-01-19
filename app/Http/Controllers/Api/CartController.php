<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addcart(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'product_id' => 'required',
            'variant_id' => 'required',
        ]);

        $variant = ProductVariant::find($request->variant_id);

        if (!$variant) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid Variant'
            ]);
        }

        // Already added qty (user wise + variant wise)
        $cartItem = Cart::where('user_id', $request->user_id)
            ->where('product_id', $request->product_id)
            ->where('variant_id', $request->variant_id)
            ->first();

        $alreadyQty = $cartItem ? $cartItem->qty : 0;

        if (($alreadyQty + $request->qty) > $variant->quantity) {
            return response()->json([
                'status' => false,
                'message' => 'Only ' . ($variant->quantity - $alreadyQty) . ' item(s) left'
            ]);
        }

        if ($cartItem) {
            $cartItem->qty += $request->qty;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => $request->user_id,
                'product_id' => $request->product_id,
                'variant_id' => $request->variant_id,
                'qty' => $request->qty,
                'price' => $request->price
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Added to cart'
        ]);
    }


    public function removecart(Request $request)
    {
        Cart::where('user_id', $request->user_id)
            ->where('product_id', $request->product_id)
            ->where('variant_id', $request->variant_id)
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Removed'
        ]);
    }


    public function updatecartqty(Request $request)
    {
        $cart = Cart::where('user_id', $request->user_id)
            ->where('product_id', $request->product_id)
            ->where('variant_id', $request->variant_id)
            ->first();

        if (!$cart) {
            return response()->json(['status' => false]);
        }

        $variant = ProductVariant::find($cart->variant_id);

        if ($request->qty > $variant->quantity) {
            return response()->json([
                'status' => false,
                'message' => 'Stock limit exceeded'
            ]);
        }

        $cart->qty = $request->qty;
        $cart->save();

        return response()->json([
            'status' => true,
            'message' => 'Qty updated'
        ]);
    }


    public function cartlist(Request $request)
    {
        $cart = Cart::with([
            'product',
            'variant.size',
            'variant.color'
        ])->where('user_id', $request->user_id)->get();

        $cart->transform(function ($item) {

            if ($item->product) {
                $item->product->image = url($item->product->image);
                $item->product->category_name = $item->product->category ? $item->product->category->name : null;
                $item->product->sub_category_name = $item->product->subcategory ? $item->product->subcategory->name : null;
                $item->product->sub_sub_category_name = $item->product->subsubcategory ? $item->product->subsubcategory->name : null;
            }

            return $item;
        });

        return response()->json([
            'status' => true,
            'data' => $cart
        ]);
    }
}
