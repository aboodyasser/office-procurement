<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    public function dashboard()
    {
        $supplierId = Auth::id();

        // منتجات المورد
        $myProducts = Product::where('user_id', $supplierId)->pluck('id');

        // الطلبات اللي فيها منتجات المورد
        $orderItems = OrderItem::with(['order.user', 'product'])
            ->whereIn('product_id', $myProducts)
            ->latest()
            ->get();

        // إجمالي المبيعات
        $totalRevenue = $orderItems->sum(fn($item) => $item->price * $item->quantity);

        // إجمالي الكميات المباعة
        $totalSold = $orderItems->sum('quantity');

        // عدد المنتجات
        $totalProducts = $myProducts->count();

        return view('supplier.dashboard', compact(
            'orderItems',
            'totalRevenue',
            'totalSold',
            'totalProducts'
        ));
    }
}
