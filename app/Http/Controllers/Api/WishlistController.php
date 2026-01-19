<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function wishlistfetch(Request $request)
    {
        $wishlist = Wishlist::with([
            'product.category',
            'product.subcategory',
            'product.subsubcategory',
            'product.images',
            'product.variants.size',
            'product.variants.color'
        ])
            ->where('user_id', $request->user_id)
            ->get();

        $wishlist->transform(function ($item) {

            if ($item->product) {
                $product = $item->product;

                // Product image
                $product->image = $product->image ? url($product->image) : null;

                // Category names
                $product->category_name = $product->category?->name;
                $product->sub_category_name = $product->subcategory?->name;
                $product->sub_sub_category_name = $product->subsubcategory?->name;

                // Product images (optional)
                $product->product_images = $product->images
                    ? $product->images->map(fn($img) => url($img->image))
                    : [];

                // Variants + Price (SAME AS get_product_details)
                $product->variants = $product->variants->map(function ($v) {
                    return [
                        'id' => $v->id,
                        'size_id' => $v->size_id,
                        'size_name' => $v->size?->name,
                        'color_id' => $v->color_id,
                        'color_name' => $v->color?->name,
                        'user_price' => $v->user_price,
                        'vendor_price' => $v->vendor_price,
                        'discount_price' => $v->discount_price,
                        'quantity' => $v->quantity,
                    ];
                });
            }

            return $item;
        });

        return response()->json([
            'status' => $wishlist->count() > 0,
            'message' => $wishlist->count() > 0
                ? 'Wishlist fetched successfully'
                : 'No wishlist items found',
            'data' => $wishlist,
        ]);
    }


    public function addwishlist(Request $request)
    {
        $request = $request->all();

        $model = new Wishlist;
        $model->user_id = $request['user_id'];
        $model->product_id = $request['product_id'];
        if ($model->save()) {
            $response = [
                'status' => true,
                'message' => 'Added in Wishlist',
                'data' => $model,
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Not Added',
            ];
        }
        return response()->json($response);
    }
    public function removewishlist(Request $request)
    {
        $request = $request->all();

        Wishlist::where('user_id', $request['user_id'])->where('product_id', $request['product_id'])->delete();
        $response = [
            'status' => true,
            'message' => 'Product Remove Successfully',
        ];
        return response()->json($response);
    }
}
