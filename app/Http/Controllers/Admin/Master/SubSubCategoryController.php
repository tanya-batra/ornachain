<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Category;
use App\Models\Master\SubSubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubSubCategoryController extends Controller
{
    public function index()
    {
        try {
            $model = SubSubCategory::with(['category', 'subcategory'])->get();
            return view('admin.master.subsubcategory.index', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load data.');
        }
    }

    public function create()
    {
        $categories = Category::where('is_active', 1)->get();
        return view('admin.master.subsubcategory.add', compact('categories'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'description' => 'required'
        ], [
            'name.required' => 'Name is required.',
            'description.required' => 'Description is required.'
        ]);

        DB::beginTransaction();
        try {
            $model = new SubSubCategory();
            $model->category_id = $request->category_id;
            $model->sub_category_id = $request->sub_category_id;
            $model->name = $request->name;
            $model->description = $request->description;

            if ($request->hasFile('image')) {
                $model->image = uploadImage($request->file('image'), 'images/subsubcategory');
            }

            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.master.subsubcategory.index')->with('success', 'SubSubCategory added successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to add SubSubCategory.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while adding SubSubCategory.');
        }
    }

    public function edit($id)
    {
        try {
            $model = SubSubCategory::findOrFail($id);
            $categories = Category::where('is_active', 1)->get();
            return view('admin.master.subsubcategory.edit', compact('model', 'categories'));
        } catch (\Throwable $e) {
            return redirect()->route('admin.master.subsubcategory.index')->with('error', 'Record not found.');
        }
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'description' => 'required'
        ], [
            'name.required' => 'Name is required.',
            'description.required' => 'Description is required.'
        ]);

        DB::beginTransaction();
        try {
            $model = SubSubCategory::find($request->id);

            if (!$model) {
                return redirect()->route('admin.master.subsubcategory.index')->with('error', 'SubSubCategory not found.');
            }
            $model->category_id = $request->category_id;
            $model->sub_category_id = $request->sub_category_id;
            $model->name = $request->name;
            $model->description = $request->description;

            if ($request->hasFile('image')) {
                $model->image = uploadImage($request->file('image'), 'images/subsubcategory');
            }


            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.master.subsubcategory.index')->with('success', 'SubSubCategory updated successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to update SubSubCategory.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while updating SubSubCategory.');
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $model = SubSubCategory::find($id);

            if (!$model) {
                return redirect()->route('admin.master.subsubcategory.index')->with('error', 'SubSubCategory not found.');
            }

            $hasSubCategories = \App\Models\Product::where('sub_subcategory_id', $id)->whereNull('deleted_at')->exists();

            if ($hasSubCategories) {
                return redirect()->route('admin.master.subsubcategory.index')->with('error', 'This Sub Subcategory cannot be deleted because it has Products.');
            }


            if ($model->delete()) {
                DB::commit();
                return redirect()->route('admin.master.subsubcategory.index')->with('success', 'SubSubCategory deleted successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to delete SubSubCategory.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while deleting SubSubCategory.');
        }
    }

    public function changeStatus($id, $active)
    {
        DB::beginTransaction();

        try {
            $model = SubSubCategory::find($id);

            if (!$model) {
                return redirect()->route('admin.master.subsubcategory.index')->with('error', 'SubSubCategory not found.');
            }


            if ($active == 0) {
                $hasActiveSubCategories = \App\Models\Product::where('sub_subcategory_id', $id)->where('is_active', 1)->exists();

                if ($hasActiveSubCategories) {
                    return redirect()->route('admin.master.subsubcategory.index')->with('error', 'This Sub Subcategory cannot be inactivated because it has Products.');
                }
            }
            // Active (1) or Inactive (0)
            $model->is_active = $active;

            if ($model->save()) {
                DB::commit();

                if ($active == 1) {
                    return redirect()->route('admin.master.subsubcategory.index')->with('success', 'SubSubCategory Active successfully.');
                } else {
                    return redirect()->route('admin.master.subsubcategory.index')->with('success', 'SubSubCategory Inactive successfully.');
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

    public function getsubcategory(Request $request)
    {
        $sub_category_id = $request->sub_category_id ?? [];

        $CategoryData = \App\Models\Master\SubCategory::where('category_id', $request->category_id)
            ->whereNull('deleted_at')
            ->get();

        return view("admin.master.subsubcategory.getsubcategory", compact('CategoryData', 'sub_category_id'));
    }

    public function getsubsubcategory(Request $request)
    {
        $sub_sub_category_id = $request->sub_sub_category_id;

        $CategoryData = \App\Models\Master\SubSubCategory::where('sub_category_id', $request->sub_category_id)
            ->whereNull('deleted_at')
            ->get();

        return view("admin.master.subsubcategory.getsubsubcategory", compact('CategoryData', 'sub_sub_category_id'));
    }
}
