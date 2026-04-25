<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
// use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Product;


class OrderController extends Controller
{
    public function store(Request $request)
    {
        $items = $request->input('items');

        if (!$items || count($items) === 0) {
            return response()->json(['success' => false, 'message' => 'السلة فارغة'], 400);
        }

        // التحقق من الكمية قبل الحفظ
        foreach ($items as $item) {
            $product = Product::find($item['id']);
            if (!$product) {
                return response()->json(['success' => false, 'message' => 'المنتج غير موجود'], 400);
            }
            if ($product->stock_quantity < $item['qty']) {
                return response()->json([
                    'success' => false,
                    'message' => 'الكمية المطلوبة غير متوفرة للمنتج: ' . $product->name
                ], 400);
            }
        }

        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['qty'];
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'total'   => $total,
            'status'  => 'completed',
        ]);

        // حفظ المنتجات وتخفيض الكمية
        foreach ($items as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item['id'],
                'quantity'   => $item['qty'],
                'price'      => $item['price'],
            ]);

            // تخفيض الكمية من المخزن
            Product::where('id', $item['id'])->decrement('stock_quantity', $item['qty']);
        }

        // إرسال إيميل
        $ownerEmail = config('mail.from.address');
        Mail::raw(
            'طلب جديد #' . $order->id . ' - المجموع: ' . $total . ' ₪',
            function ($msg) use ($ownerEmail) {
                $msg->to($ownerEmail)->subject('طلب جديد من المتجر');
            }
        );

        return response()->json(['success' => true, 'order_id' => $order->id]);
    }

    public function myOrders()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('shop.my-orders', compact('orders'));
    }
}
