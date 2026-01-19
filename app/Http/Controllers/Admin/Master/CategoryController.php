<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        try {
            $model = Category::all();
            return view('admin.master.category.index', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load data.');
        }
    }

    public function create()
    {
        return view('admin.master.category.add');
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
            $model = new Category();

            $model->name = $request->name;
            $model->description = $request->description;
            if ($request->hasFile('image')) {
                $model->image = uploadImage($request->file('image'), 'images/category');
            }

            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.master.category.index')->with('success', 'Category added successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to add Category.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            dd($e->getMessage(), $e->getLine(), $e->getFile());
            return redirect()->back()->with('error', 'Something went wrong while adding Category.');
        }
    }

    public function edit($id)
    {
        try {
            $model = Category::findOrFail($id);
            return view('admin.master.category.edit', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->route('admin.master.category.index')->with('error', 'Record not found.');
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
            $model = Category::find($request->id);

            if (!$model) {
                return redirect()->route('admin.master.category.index')->with('error', 'Category not found.');
            }

            $model->name = $request->name;
            $model->description = $request->description;
            if ($request->hasFile('image')) {
                $model->image = uploadImage($request->file('image'), 'images/category');
            }

            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.master.category.index')->with('success', 'Category updated successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to update Category.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while updating Category.');
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $category = Category::find($id);

            if (!$category) {
                return redirect()->route('admin.master.category.index')->with('error', 'Category not found.');
            }

            $hasSubCategories = \App\Models\Master\SubCategory::where('category_id', $id)->whereNull('deleted_at')->exists();

            if ($hasSubCategories) {
                return redirect()->route('admin.master.category.index')->with('error', 'This category cannot be deleted because it has subcategories.');
            }

            $category->delete();
            DB::commit();

            return redirect()->route('admin.master.category.index')->with('success', 'Category deleted successfully.');
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while deleting category.');
        }
    }


    public function changeStatus($id, $active)
    {
        DB::beginTransaction();

        try {
            $model = Category::find($id);

            if (!$model) {
                return redirect()->route('admin.master.category.index')->with('error', 'Category not found.');
            }

            if ($active == 0) {
                $hasActiveSubCategories = \App\Models\Master\SubCategory::where('category_id', $id)->where('is_active', 1)->exists();

                if ($hasActiveSubCategories) {
                    return redirect()->route('admin.master.category.index')->with('error', 'This category cannot be inactivated because it has subcategories.');
                }
            }
            // Active (1) or Inactive (0)
            $model->is_active = $active;

            if ($model->save()) {
                DB::commit();

                if ($active == 1) {
                    return redirect()->route('admin.master.category.index')->with('success', 'Category Active successfully.');
                } else {
                    return redirect()->route('admin.master.category.index')->with('success', 'Category Inactive successfully.');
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
