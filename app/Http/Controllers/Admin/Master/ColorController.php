<?php

namespace App\Http\Controllers\Admin\master;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ColorController extends Controller
{
    public function index()
    {
        try {
            $model = Color::all();
            return view('admin.master.color.index', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load data.');
        }
    }

    public function create()
    {
        return view('admin.master.color.add');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'code' => 'required'
        ], [
            'name.required' => 'Name is required.',
            'code.required' => 'Color code is required.'
        ]);

        DB::beginTransaction();
        try {
            $model = new Color();
            $model->name = $request->name;
            $model->code = $request->code;

            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.master.color.index')->with('success', 'Color added successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to add Color.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while adding Color.');
        }
    }

    public function edit($id)
    {
        try {
            $model = Color::findOrFail($id);
            return view('admin.master.color.edit', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->route('admin.master.color.index')->with('error', 'Record not found.');
        }
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'code' => 'required'
        ], [
            'name.required' => 'Name is required.',
            'code.required' => 'Color code is required.'
        ]);

        DB::beginTransaction();
        try {
            $model = Color::find($request->id);

            if (!$model) {
                return redirect()->route('admin.master.color.index')->with('error', 'Color not found.');
            }

            $model->name = $request->name;
            $model->code = $request->code;

            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.master.color.index')->with('success', 'Color updated successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to update Color.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while updating Color.');
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $model = Color::find($id);

            if (!$model) {
                return redirect()->route('admin.master.color.index')->with('error', 'Color not found.');
            }

            if ($model->delete()) {
                DB::commit();
                return redirect()->route('admin.master.color.index')->with('success', 'Color deleted successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to delete Color.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while deleting Color.');
        }
    }

    public function changeStatus($id, $active)
    {
        DB::beginTransaction();
        try {
            $model = Color::find($id);

            if (!$model) {
                return redirect()->route('admin.master.color.index')->with('error', 'Color not found.');
            }

            $model->is_active = $active;

            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.master.color.index')
                    ->with('success', $active == 1 ? 'Color Active successfully.' : 'Color Inactive successfully.');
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
