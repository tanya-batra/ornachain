<?php

namespace App\Http\Controllers\Admin\master;

use App\Http\Controllers\Controller;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SizeController extends Controller
{
    public function index()
    {
        try {
            $model = Size::all();
            return view('admin.master.size.index', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load data.');
        }
    }

    public function create()
    {
        return view('admin.master.size.add');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required'
        ], [
            'name.required' => 'Name is required.'
        ]);

        DB::beginTransaction();
        try {
            $model = new Size();
            $model->name = $request->name;

            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.master.size.index')->with('success', 'Size added successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to add Size.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while adding Size.');
        }
    }

    public function edit($id)
    {
        try {
            $model = Size::findOrFail($id);
            return view('admin.master.size.edit', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->route('admin.master.size.index')->with('error', 'Record not found.');
        }
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required'
        ], [
            'name.required' => 'Name is required.'
        ]);

        DB::beginTransaction();
        try {
            $model = Size::find($request->id);

            if (!$model) {
                return redirect()->route('admin.master.size.index')->with('error', 'Size not found.');
            }

            $model->name = $request->name;

            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.master.size.index')->with('success', 'Size updated successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to update Size.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while updating Size.');
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $model = Size::find($id);

            if (!$model) {
                return redirect()->route('admin.master.size.index')->with('error', 'Size not found.');
            }

            if ($model->delete()) {
                DB::commit();
                return redirect()->route('admin.master.size.index')->with('success', 'Size deleted successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to delete Size.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while deleting Size.');
        }
    }

    public function changeStatus($id, $active)
    {
        DB::beginTransaction();
        try {
            $model = Size::find($id);

            if (!$model) {
                return redirect()->route('admin.master.size.index')->with('error', 'Size not found.');
            }

            $model->is_active = $active;

            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.master.size.index')
                    ->with('success', $active == 1 ? 'Size Active successfully.' : 'Size Inactive successfully.');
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
