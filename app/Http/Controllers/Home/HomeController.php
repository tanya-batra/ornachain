<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Master\Artists;
use App\Models\Master\Category;
use App\Models\Master\SubCategory;
use App\Models\Master\SubSubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function Dashboard()
    {
        $totalcategory = Category::where('is_active', 1)->count();
        $totalsubcategory = SubCategory::where('is_active', 1)->count();
        $totalsubsubcategory = SubSubCategory::where('is_active', 1)->count();
        return view('home.dashboard', compact('totalcategory', 'totalsubcategory', 'totalsubsubcategory'));
    }
    public function myprofile()
    {
        return view('home.my-profile');
    }
    public function account_settings()
    {
        $model = Auth::user();
        return view('home.account-settings', compact('model'));
    }
    public function profile_update(Request $request)
    {
        $admin = auth()->guard('admin')->user();

        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
        ], [
            'name.required' => 'User name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email.',
            'email.unique' => 'This email is already registered.',
        ]);

        DB::beginTransaction();
        try {
            $model = Admin::find($admin->id);
            $model->name = $request->name;
            $model->email = $request->email;

            if ($request->hasFile('image')) {
                $model->image = uploadImage($request->file('image'), 'images/profile');
            }

            $model->save();
            DB::commit();

            return redirect()->route('admin.myprofile')->with('success', 'Profile updated successfully.');
        } catch (\Throwable $e) {
            DB::rollback();
            return redirect()->route('admin.myprofile')->with('error', 'Something went wrong while updating Admin User.');
        }
    }

    public function change_password()
    {
        return view('home.change-password');
    }
    public function update_password(Request $request)
    {
        $validatedData = $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|min:6',
        ], [
            'old_password.required' => 'Old password is required.',
            'new_password.required' => 'New password is required.',
            'new_password.min' => 'New password must be at least 6 characters.',
            'confirm_password.required' => 'Confirm password is required.',
            'confirm_password.min' => 'Confirm password must be at least 6 characters.',
        ]);

        $admin = auth()->guard('admin')->user();
        $model = Admin::find($admin->id);

        if (!Hash::check($request->old_password, $model->password)) {
            return redirect()->back()->withErrors(['old_password' => 'Current password is incorrect.']);
        }

        $model->password = Hash::make($request->confirm_password);
        $model->save();

        return redirect()->route('login')->with('success', 'Password updated successfully.');
    }
}
