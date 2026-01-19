<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Admin\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $model = Admin::all();
        return view('admin.admin_user.index', compact('model'));
    }

    public function create()
    {
        $model = Role::all();
        return view('admin.admin_user.add', compact('model'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'role_id' => 'required',
            'name' => 'required',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6',
        ], [
            'role_id.required' => 'Role is required.',
            'name.required' => 'User name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
        ]);

        DB::beginTransaction();
        try {

            $role_name = Role::where('id', $request->role_id)->value('name');
            $model = new Admin();
            $model->role_id = $request->role_id;
            $model->role_name = $role_name;
            $model->name = $request->name;
            $model->email  = $request->email;
            $model->password = Hash::make($request->password);
            $model->image = uploadImage($request->file('image'), 'images/profile');


            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.admin_user.index')
                    ->with('success', 'Admin added successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to add Admin.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while adding Admin.');
        }
    }

    public function edit($id)
    {
        try {
            $model = Admin::findOrFail($id);
            $role = Role::all();
            return view('admin.admin_user.edit', compact('model', 'role'));
        } catch (\Throwable $e) {
            return redirect()->route('admin.admin_user.index')->with('error', 'Record not found.');
        }
    }


    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'role_id' => 'required',
            'name' => 'required',
        ], [
            'role_id.required' => 'Role is required.',
            'name.required' => 'User name is required.',
        ]);

        DB::beginTransaction();
        try {

            $model = Admin::find($request->id);

            if (!$model) {
                return redirect()->route('admin.admin_user.index')
                    ->with('error', 'Admin not found.');
            }

            $role_name = Role::where('id', $request->role_id)->value('name');

            $model->role_id = $request->role_id;
            $model->role_name = $role_name;
            $model->name = $request->name;

            if ($model->save()) {
                DB::commit();
                return redirect()->route('admin.admin_user.index')
                    ->with('success', 'Admin User updated successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to update Admin User.');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while updating Admin User.');
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {

            $model = Admin::find($id);

            if (!$model) {
                return redirect()->route('admin.admin_user.index')
                    ->with('error', 'Admin not found.');
            }

            if ($model->delete()) {
                DB::commit();
                $status = 'success';
                $message = "Admin deleted successfully.";
            } else {
                DB::rollback();
                $status = 'error';
                $message = "Failed to delete Admin.";
            }
        } catch (\Throwable $e) {
            DB::rollback();
            $status = 'error';
            $message = "Something went wrong while deleting Admin.";
        }

        return redirect()->route('admin.admin_user.index')->with($status, $message);
    }
}
