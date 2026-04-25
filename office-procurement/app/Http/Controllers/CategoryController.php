<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
public function store(Request $request)
{
    $request->validate([
        'name_ar' => 'required|unique:categories,name_ar',
        'name_en' => 'nullable|unique:categories,name_en',
    ]);

    Category::create([
        'name_ar' => $request->name_ar,
        'name_en' => $request->name_en,
        'slug' => Str::slug($request->name_en ?? $request->name_ar),
    ]);

    return back()->with('success', __('messages.category_saved'));
}
}
