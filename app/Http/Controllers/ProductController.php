<?php

namespace App\Http\Controllers;

use App\Models\Product; // تأكد أن اسم الموديل Product
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
public function index() {
    $products = Product::all(); // جلب كل شيء
    return view('shop', compact('products'));
}

public function show($id) {
    $products = Product::where('category_id', $id)->get();
    $category = \App\Models\Category::findOrFail($id);
    return view('shop', compact('products', 'category'));
}

}

