<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use App\Models\Master\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        try {
            $model = Product::all();
            return view('admin.product.index', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load data.');
        }
    }

    public function create()
    {
        $categories = Category::where('is_active', 1)->get();
        $sizes = Size::where('is_active', 1)->get();
        $colors = Color::where('is_active', 1)->get();

        return view('admin.product.add', compact('categories', 'sizes', 'colors'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'description' => 'required'
        ], [
            'title.required' => 'Title is required.',
            'description.required' => 'Description is required.'
        ]);

        DB::beginTransaction();
        try {
            // 🔹 PRODUCT SAVE
            $model = new Product();
            $model->category_id = $request->category_id;
            $model->sub_category_id = $request->sub_category_id;
            $model->sub_sub_category_id = $request->sub_sub_category_id;
            $model->title = $request->title;
            $model->description = $request->description;

            if ($request->hasFile('image')) {
                $model->image = uploadImage($request->file('image'), 'images/product');
            }

            if ($model->save()) {

                // 🔹 VARIANTS SAVE
                foreach ($request->variants as $key => $variant) {

                    [$sizeId, $colorId] = explode('_', $key);

                    ProductVariant::create([
                        'product_id' => $model->id,
                        'size_id' => $sizeId ?: null,
                        'color_id' => $colorId ?: null,
                        'user_price' => $variant['user_price'],
                        'vendor_price' => $variant['vendor_price'] ?? null,
                        'discount_price' => $variant['discount_price'] ?? null,
                        'quantity' => $variant['quantity'],
                    ]);
                }

                // 🔹 GALLERY IMAGES
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $img) {
                        ProductImage::create([
                            'product_id' => $model->id,
                            'image' => uploadImage($img, 'images/product/gallery'),
                        ]);
                    }
                }

                DB::commit();
                return redirect()->route('admin.product.index')->with('success', 'Product added successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to add Product.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            dd($e->getMessage(), $e->getLine(), $e->getFile());
            return redirect()->back()->with('error', 'Something went wrong while adding Product.');
        }
    }

    public function edit($id)
    {
        try {
            $model = Product::with('images')->findOrFail($id);
            $categories = Category::where('is_active', 1)->get();
            $sizes = Size::where('is_active', 1)->get();
            $colors = Color::where('is_active', 1)->get();
            return view('admin.product.edit', compact('model', 'categories', 'sizes', 'colors'));
        } catch (\Throwable $e) {
            return redirect()->route('admin.product.index')->with('error', 'Record not found.');
        }
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'description' => 'required',
        ], [
            'title.required' => 'Title is required.',
            'description.required' => 'Description is required.',
        ]);

        DB::beginTransaction();
        try {
            $model = Product::find($request->id);

            if (!$model) {
                return redirect()->route('admin.product.index')->with('error', 'Product not found.');
            }

            $model->category_id = $request->category_id;
            $model->sub_category_id = $request->sub_category_id;
            $model->sub_sub_category_id = $request->sub_sub_category_id;
            $model->title = $request->title;
            $model->description = $request->description;

            if ($request->hasFile('image')) {
                $model->image = uploadImage(
                    $request->file('image'),
                    'images/product'
                );
            }

            if ($model->save()) {

                // Purane variants delete
                ProductVariant::where('product_id', $model->id)->delete();

                // New variants insert
                foreach ($request->variants as $key => $variant) {

                    [$sizeId, $colorId] = explode('_', $key);

                    ProductVariant::create([
                        'product_id' => $model->id,
                        'size_id' => $sizeId ?: null,
                        'color_id' => $colorId ?: null,
                        'user_price' => $variant['user_price'] ?? null,
                        'vendor_price' => $variant['vendor_price'] ?? null,
                        'discount_price' => $variant['discount_price'] ?? null,
                        'quantity' => $variant['quantity'],
                    ]);
                }

                foreach ($request->file('images', []) as $index => $img) {

                    if ($img) {
                        $oldImageId = $request->old_image_ids[$index] ?? null;

                        if ($oldImageId) {
                            $oldImage = ProductImage::find($oldImageId);
                            if ($oldImage) {
                                $oldImage->delete();
                            }
                        }

                        ProductImage::create([
                            'product_id' => $model->id,
                            'image' => uploadImage(
                                $img,
                                'images/product/gallery'
                            ),
                        ]);
                    }
                }

                DB::commit();
                return redirect()->route('admin.product.index')->with('success', 'Product updated successfully.');
            }

            DB::rollback();
            return redirect()->back()->with('error', 'Failed to update Product.');
        } catch (\Throwable $e) {
            DB::rollback();
            dd($e->getMessage(), $e->getLine());
            return redirect()->back()->with('error', 'Something went wrong while update Product.');
        }
    }


    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $model = Product::find($id);

            if (!$model) {
                return redirect()->route('admin.product.index')->with('error', 'Product not found.');
            }

            // 🔴 NEW: delete variants first
            ProductVariant::where('product_id', $id)->delete();

            if ($model->delete()) {
                DB::commit();
                return redirect()->route('admin.product.index')->with('success', 'Product deleted successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to delete Product.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while deleting Product.');
        }
    }

    public function changeStatus($id, $active)
    {
        DB::beginTransaction();

        try {
            $model = Product::find($id);

            if (!$model) {
                return redirect()->route('admin.product.index')->with('error', 'Product not found.');
            }
            // Active (1) or Inactive (0)
            $model->is_active = $active;
            ProductVariant::where('product_id', $id)->update(['is_active' => $active]);

            if ($model->save()) {
                DB::commit();

                if ($active == 1) {
                    return redirect()->route('admin.product.index')->with('success', 'Product Active successfully.');
                } else {
                    return redirect()->route('admin.product.index')->with('success', 'Product Inactive successfully.');
                }
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to change status.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while changing status.');
        }
    }
}
