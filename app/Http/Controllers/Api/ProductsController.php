<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{

    public function get_banner()
    {
        $banner = Banner::all();

        $banner->transform(function ($item) {
            $item->image = url($item->image);
            return $item;
        });

        return response()->json([
            'status' => true,
            'message' => 'Data fetched successfully',
            'data' => $banner,
        ]);
    }

    public function get_product()
    {
        $products = Product::with([
            'category',
            'subcategory',
            'subsubcategory',
            'variants.size',
            'variants.color'
        ])
            ->where('is_active', 1)
            ->get();

        $products->transform(function ($item) {

            //  Product image full URL
            $item->image = $item->image ? url($item->image) : null;

            //  Category
            if ($item->category) {
                $item->category->image = $item->category->image
                    ? url($item->category->image)
                    : null;
                $item->category_name = $item->category->name;
            } else {
                $item->category_name = null;
            }

            //  Sub Category
            if ($item->subcategory) {
                $item->subcategory->image = $item->subcategory->image
                    ? url($item->subcategory->image)
                    : null;
                $item->sub_category_name = $item->subcategory->name;
            } else {
                $item->sub_category_name = null;
            }

            //  Sub Sub Category (✅ FIXED HERE)
            if ($item->subsubcategory) {
                $item->subsubcategory->image = $item->subsubcategory->image
                    ? url($item->subsubcategory->image)
                    : null;
                $item->sub_sub_category_name = $item->subsubcategory->name;
            } else {
                $item->sub_sub_category_name = null;
            }

            //  Variants
            $item->variants = $item->variants->map(function ($v) {
                return [
                    'id' => $v->id,
                    'user_price' => $v->user_price,
                    'vendor_price' => $v->vendor_price,
                    'discount_price' => $v->discount_price,
                    'quantity' => $v->quantity,
                ];
            });

            return $item;
        });

        return response()->json([
            'status' => true,
            'message' => 'Products fetched successfully',
            'data' => $products
        ]);
    }

    public function get_product_details(Request $request)
    {
        $id = $request->id;

        $product = Product::with(['category', 'subcategory', 'subsubcategory', 'images', 'variants.size', 'variants.color'])
            ->where('is_active', 1)->find($id);

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found',
                'data' => null
            ], 404);
        }

        // Category names
        $product->category_name = $product->category ? $product->category->name : null;
        $product->sub_category_name = $product->subcategory ? $product->subcategory->name : null;
        $product->sub_sub_category_name = $product->subsubcategory ? $product->subsubcategory->name : null;

        // Product images
        $product->product_images = $product->images->map(fn($img) => url($img->image));

        // Variants
        $product->variants = $product->variants->map(function ($v) {
            return [
                'id' => $v->id,
                'size_id' => $v->size_id,
                'size_name' => $v->size ? $v->size->name : null,
                'color_id' => $v->color_id,
                'color_name' => $v->color ? $v->color->name : null,
                'user_price' => $v->user_price,
                'vendor_price' => $v->vendor_price,
                'discount_price' => $v->discount_price,
                'quantity' => $v->quantity
            ];
        });

        return response()->json([
            'status' => true,
            'message' => 'Product fetched successfully',
            'data' => $product
        ]);
    }
}
