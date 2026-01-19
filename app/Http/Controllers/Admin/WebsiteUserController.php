<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class WebsiteUserController extends Controller
{
  public function index()
    {
        try {
            $users = User::with('addresses')->get();

            return view('admin.website.index', compact('users'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load users data');
        }
    }
}
