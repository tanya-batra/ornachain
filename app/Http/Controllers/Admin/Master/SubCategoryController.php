<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Category;
use App\Models\Master\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubCategoryController extends Controller
{
    public function index()
    {
        try {
            $model = SubCategory::with(['category'])->get();
            return view('admin.master.subcategory.index', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load data.');
        }
    }

    public function create()
    {
        $categories = Category::where('is_active', 1)->get();
        return view('admin.master.subcategory.add', compact('categories'));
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
            $model = new SubCategory();
            $model->category_id = $request->category_id;
            $model->name = $request->name;
            $model->description = $request->description;


            if ($request->hasFile('image')) {
                $model->image = uploadImage($request->file('image'), 'images/subcategory');
            }


            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.master.subcategory.index')->with('success', 'SubCategory added successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to add SubCategory.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while adding SubCategory.');
        }
    }

    public function edit($id)
    {
        try {
            $model = SubCategory::findOrFail($id);
            $categories = Category::where('is_active', 1)->get();
            return view('admin.master.subcategory.edit', compact('model', 'categories'));
        } catch (\Throwable $e) {
            return redirect()->route('admin.master.subcategory.index')->with('error', 'Record not found.');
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
            $model = SubCategory::find($request->id);

            if (!$model) {
                return redirect()->route('admin.master.subcategory.index')->with('error', 'SubCategory not found.');
            }
            $model->category_id = $request->category_id;
            $model->name = $request->name;
            $model->description = $request->description;

            if ($request->hasFile('image')) {
                $model->image = uploadImage($request->file('image'), 'images/subcategory');
            }

            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.master.subcategory.index')->with('success', 'SubCategory updated successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to update SubCategory.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while updating SubCategory.');
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $model = SubCategory::find($id);

            if (!$model) {
                return redirect()->route('admin.master.subcategory.index')->with('error', 'SubCategory not found.');
            }

            $hasSubCategories = \App\Models\Master\SubSubCategory::where('sub_category_id', $id)->whereNull('deleted_at')->exists();

            if ($hasSubCategories) {
                return redirect()->route('admin.master.subcategory.index')->with('error', 'This Sub category cannot be deleted because it has Sub sub categories.');
            }

            if ($model->delete()) {
                DB::commit();
                return redirect()->route('admin.master.subcategory.index')->with('success', 'SubCategory deleted successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to delete SubCategory.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while deleting SubCategory.');
        }
    }

    public function changeStatus($id, $active)
    {
        DB::beginTransaction();

        try {
            $model = SubCategory::find($id);

            if (!$model) {
                return redirect()->route('admin.master.subcategory.index')->with('error', 'SubCategory not found.');
            }

            if ($active == 0) {
                $hasActiveSubCategories = \App\Models\Master\SubSubCategory::where('sub_category_id', $id)->where('is_active', 1)->exists();

                if ($hasActiveSubCategories) {
                    return redirect()->route('admin.master.subcategory.index')->with('error', 'This Sub category cannot be inactivated because it has subcategories.');
                }
            }
            // Active (1) or Inactive (0)
            $model->is_active = $active;

            if ($model->save()) {
                DB::commit();

                if ($active == 1) {
                    return redirect()->route('admin.master.subcategory.index')->with('success', 'SubCategory Active successfully.');
                } else {
                    return redirect()->route('admin.master.subcategory.index')->with('success', 'SubCategory Inactive successfully.');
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
