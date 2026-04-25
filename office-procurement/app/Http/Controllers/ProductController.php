<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // عرض نموذج إضافة منتج
    public function create()
    {
        $categories = Category::all(); // لجلب التصنيفات للعرض في الـ Select box
        return view('products.create', compact('categories'));
    }

    // حفظ المنتج الجديد
    public function store(Request $request)
{
    // 1. إضافة validation للصورة
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'name_en' => 'nullable|string|max:255',
        'price' => 'required|numeric|min:0',
        'stock_quantity' => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // إضافة التحقق من الصورة
    ]);

    // 2. معالجة رفع الصورة
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('products', 'public');
        $validated['image'] = $path; // حفظ مسار الصورة في قاعدة البيانات
    }

    // 3. إضافة المورد الحالي
    $validated['user_id'] = Auth::id();

    // 4. الحفظ
    Product::create($validated);

    return redirect()->back()->with('success', __('messages.product_saved'));
}

    public function index()
    {
        // جلب المنتجات مع تصنيفاتها للمورد الحالي فقط
        $products = Product::where('user_id', Auth::id())->with('category')->get();
        return view('products.index', compact('products'));
    }

    public function destroy($id)
    {
        // استخدام Auth::id() بدلاً من auth()->id()
        $product = Product::where('user_id', Auth::id())->findOrFail($id);
        $product->delete();

    return back()->with('success', __('messages.product_deleted'));
    }

         // لعرض صفحة التعديل
    public function edit($id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

        // لحفظ التعديلات في قاعدة البيانات
    public function update(Request $request, $id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);

        // 1. التحقق من البيانات الأساسية
        $data = $request->validate([
            'name' => 'required',
            'name_en' => 'nullable|string|max:255',
            'price' => 'required|numeric',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'category_id' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // التحقق من الصورة
        ]);

        // 2. معالجة رفع الصورة (إذا تم رفع صورة جديدة)
        if ($request->hasFile('image')) {
            // رفع الصورة الجديدة وتخزين مسارها
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        // 3. تحديث البيانات
        $product->update($data);

        return redirect()->route('products.index')->with('success', __('messages.product_updated'));
    }
}
