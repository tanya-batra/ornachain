<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BannerController extends Controller
{
    public function index()
    {
        try {
            $model = Banner::all();
            return view('admin.banner.index', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load data.');
        }
    }

    public function create()
    {
        return view('admin.banner.add');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'buttonText' => 'required',
            'description' => 'required',
            'heading' => 'required'
        ], [
            'title.required' => 'Title is required.',
            'buttonText.required' => 'ButtonText is required.',
            'description.required' => 'Description is required.',
            'heading.required' => 'Heading is required.'
        ]);

        DB::beginTransaction();
        try {
            $model = new Banner();

            $model->title = $request->title;
            $model->buttonText = $request->buttonText;
            $model->description = $request->description;
            $model->heading = $request->heading;



            if ($request->hasFile('image')) {
                $model->image = uploadImage($request->file('image'), 'images/banner');
            }


            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.banner.index')->with('success', 'Banner added successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to add Banner.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while adding Banner.');
        }
    }

    public function edit($id)
    {
        try {
            $model = Banner::findOrFail($id);
            return view('admin.banner.edit', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->route('admin.banner.index')->with('error', 'Record not found.');
        }
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'buttonText' => 'required',
            'description' => 'required',
            'heading' => 'required'
        ], [
            'title.required' => 'Title is required.',
            'buttonText.required' => 'ButtonText is required.',
            'description.required' => 'Description is required.',
            'heading.required' => 'Heading is required.'
        ]);

        DB::beginTransaction();
        try {
            $model = Banner::find($request->id);

            if (!$model) {
                return redirect()->route('admin.banner.index')->with('error', 'Banner not found.');
            }

            $model->title = $request->title;
            $model->buttonText = $request->buttonText;
            $model->description = $request->description;
            $model->heading = $request->heading;



            if ($request->hasFile('image')) {
                $model->image = uploadImage($request->file('image'), 'images/banner');
            }


            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.banner.index')->with('success', 'Banner updated successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to update Banner.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while updating Banner.');
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $model = Banner::find($id);

            if (!$model) {
                return redirect()->route('admin.banner.index')->with('error', 'Banner not found.');
            }

            if ($model->delete()) {
                DB::commit();
                return redirect()->route('admin.banner.index')->with('success', 'Banner deleted successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to delete Banner.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while deleting Banner.');
        }
    }

    public function changeStatus($id, $active)
    {
        DB::beginTransaction();

        try {
            $model = Banner::find($id);

            if (!$model) {
                return redirect()->route('admin.banner.index')->with('error', 'Banner not found.');
            }
            // Active (1) or Inactive (0)
            $model->is_active = $active;

            if ($model->save()) {
                DB::commit();

                if ($active == 1) {
                    return redirect()->route('admin.banner.index')->with('success', 'Banner Active successfully.');
                } else {
                    return redirect()->route('admin.banner.index')->with('success', 'Banner Inactive successfully.');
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
