<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Category;

class AdminController extends Controller
{
    public function index()
    {
        $users      = User::all();
        $totalUsers = User::count();
        $categories = Category::all();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total');
        $orders = Order::with('user')->latest()->get();

        return view('admin.dashboard', compact(
            'users',
            'totalUsers',
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'orders',
            'categories'
        ));
    }

    public function upgrade($id)
    {
        $user = User::findOrFail($id);
        $user->assignRole('supplier');
        return back()->with('success', 'تم ترقية المستخدم بنجاح!');
    }

    public function updateOrderStatus($id)
    {
        $order = Order::findOrFail($id);
        $order->status = $order->status === 'pending' ? 'completed' : 'pending';
        $order->save();
        return back()->with('success', 'تم تغيير حالة الطلب!');
    }

    public function destroyCategory($id)
{
    Category::findOrFail($id)->delete();
    return back()->with('success', 'تم حذف التصنيف!');
}

}
