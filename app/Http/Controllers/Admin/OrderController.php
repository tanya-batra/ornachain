<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        try {
            $model = Order::all();
             return view('admin.order.index', compact('model'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Unable to load data.');
        }
    }
}
