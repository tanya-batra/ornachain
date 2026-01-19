<?php

namespace App\Http\Controllers\Admin\Role;

use App\Http\Controllers\Controller;
use App\Models\Admin\Role;
use App\Models\Admin\RolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $model = Role::all();
        return view('admin.role.index', compact('model'));
    }

    public function create()
    {
        return view('admin.role.add');
    }



    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:roles,name',
        ], [
            'name.required' => 'Role name is required.',
            'name.unique'   => 'This role already exists.',
        ]);

        DB::beginTransaction();
        try {

            $model = new Role();
            $model->name = $request->name;

            if ($model->save()) {
                DB::commit();
                $status = 'success';
                $message = "Role added successfully.";
            } else {
                DB::rollback();
                $status = 'error';
                $message = "Failed to add role.";
            }
        } catch (\Throwable $e) {
            DB::rollback();
            $status = 'error';
            $message = "Something went wrong while adding role.";
        }

        return redirect()->route('admin.role.index')->with($status, $message);
    }
    public function edit($id)
    {
        try {
            $model = Role::findOrFail($id);
            return view('admin.role.edit', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->route('admin.role.index')->with('error', 'Record not found.');
        }
    }


    public function update(Request $request)
    {

        $validatedData = $request->validate([
            'name' => 'required|unique:roles,name,' . $request->id,
        ], [
            'name.required' => 'Role name is required.',
            'name.unique'   => 'This role already exists.',
        ]);

        DB::beginTransaction();
        try {

            $model = Role::find($request->id);

            if (!$model) {
                return redirect()->route('admin.role.index')
                    ->with('error', 'Role not found.');
            }

            $model->name = $request->name;

            if ($model->save()) {
                DB::commit();
                $status = 'success';
                $message = "Role updated successfully.";
            } else {
                DB::rollback();
                $status = 'error';
                $message = "Failed to update role.";
            }
        } catch (\Throwable $e) {
            DB::rollback();
            $status = 'error';
            $message = "Something went wrong while updating role.";
        }

        return redirect()->route('admin.role.index')->with($status, $message);
    }


    // public function delete($id)
    // {
    //     DB::beginTransaction();
    //     try {

    //         $model = Role::find($id);

    //         if (!$model) {
    //             return redirect()->route('admin.role.index')
    //                 ->with('error', 'Role not found.');
    //         }

    //         if ($model->delete()) {
    //             DB::commit();
    //             $status = 'success';
    //             $message = "Role deleted successfully.";
    //         } else {
    //             DB::rollback();
    //             $status = 'error';
    //             $message = "Failed to delete role.";
    //         }
    //     } catch (\Throwable $e) {
    //         DB::rollback();
    //         $status = 'error';
    //         $message = "Something went wrong while deleting role.";
    //     }

    //     return redirect()->route('admin.role.index')->with($status, $message);
    // }

    public function delete($id)
    {
        DB::beginTransaction();
        try {

            $role = Role::find($id);

            if (!$role) {
                return redirect()->route('admin.role.index')
                    ->with('error', 'Role not found.');
            }

            if ($role->name === 'Super Admin') {
                return redirect()->route('admin.role.index')
                    ->with('error', 'Super Admin role cannot be deleted.');
            }

            $role->delete();
            DB::commit();

            return redirect()->route('admin.role.index')
                ->with('success', 'Role deleted successfully.');
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->route('admin.role.index')
                ->with('error', 'Something went wrong while deleting role.');
        }
    }


    public function permission($id)
    {
        // Get Role
        $role = Role::find($id);

        // List of modules
        $modules = [
            'Dashboard',
            'RolePermission',
            'Roles',
            'Permissions',
            'AdminUsers',
            'DynamicPages',
            'Generator',
            'Master',
            'Category',
            'SubCategory',
            'SubSubCategory',
            'Product',
            'Banner',
            'Size',
            'Color',
            'Order',
            'WebsiteUser',
        ];

        // Get saved permissions of this role
        $rolePermissions = RolePermission::where('role_id', $id)->get()
            ->keyBy(function ($item) {
                return strtolower($item->module_name);
            });

        // Logged in admin permissions
        $loggedUserPermissions = auth()->guard('admin')->user()->role->permissions
            ->keyBy(function ($item) {
                return strtolower($item->module_name);
            });

        // Send all data to view
        return view('admin.role.permission', compact(
            'id',
            'modules',
            'rolePermissions',
            'loggedUserPermissions',
            'role'
        ));
    }


    public function permissionSave(Request $request)
    {

        DB::beginTransaction();

        try {

            $role_id = $request->role_id;

            // Check if role exists
            $role = Role::find($role_id);
            if (! $role) {
                DB::rollBack();
                return back()->withErrors(['Invalid Role']);
            }

            // Delete old permissions
            RolePermission::where('role_id', $role_id)->delete();

            foreach ($request->modules as $module) {

                $permission = new RolePermission();
                $permission->role_id = $role_id;
                $permission->role_name = $role->name;
                $permission->module_name = $module['name'];
                $permission->view   = !empty($module['permissions']['view']) ? 1 : 0;
                $permission->create = !empty($module['permissions']['create']) ? 1 : 0;
                $permission->edit   = !empty($module['permissions']['edit']) ? 1 : 0;
                $permission->delete = !empty($module['permissions']['delete']) ? 1 : 0;

                $permission->save();
            }
            DB::commit();
            return redirect()->route('admin.role.index')->with('success', 'Permissions Updated Successfully');
        } catch (\Throwable $e) {

            DB::rollBack();
            return back()->withErrors(['Something went wrong!', $e->getMessage(),]);
        }
    }
}
