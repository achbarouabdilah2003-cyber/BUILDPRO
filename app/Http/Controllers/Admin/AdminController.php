<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // مهم لحذف الصور من المجلد

class AdminController extends Controller
{
    // 1. عرض الإحصائيات (Dashboard)
public function index(Request $request) {
    // 1. جلب التاريخ من الفلتر، وإذا كان فارغاً نستخدم تاريخ اليوم
    $filterDate = $request->get('filter_date', date('Y-m-d'));

    $data = [
        'user_count'         => User::count(), 
        'all_products_count' => Product::count(), 
        // 2. تصفية عدد الطلبات بناءً على التاريخ المختار
        'order_count'        => Order::whereDate('created_at', $filterDate)->count(),
        // 3. تصفية الأرباح بناءً على التاريخ المختار
        'total_revenue'      => Order::whereDate('created_at', $filterDate)->sum('total_amount') ?? 0,
        'out_of_stock'       => Product::where('price', '<=', 0)->count(),
        'recent_products'    => Product::orderBy('id', 'desc')->take(5)->get(), 
    ];

    $chart_labels = ["Jan", "Feb", "Mar", "Apr", "May"]; 
    $chart_data = [0, 0, 0, 0, 0];

    return view('admin.dashboard', compact('data', 'filterDate', 'chart_labels', 'chart_data'));
}

    // 2. عرض جدول المنتجات
    public function products() {
        // نستخدم with('category') لجلب اسم القسم مباشرة وتقليل ضغط قاعدة البيانات
        $products = Product::orderBy('id', 'desc')->get();
        $categories = Category::all();
        return view('admin.products', compact('products', 'categories'));
    }

    // 3. عرض الطلبيات
    public function orders() {
        $orders = Order::orderBy('id', 'desc')->get();
        return view('admin.orders', compact('orders'));
    }

    // 4. حفظ منتج جديد
    public function storeProduct(Request $request) {
        // التحقق من البيانات (Validation)
        $request->validate([
            'product_name' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imageName = time().'.'.$request->image->extension();  
        $request->image->move(public_path('images'), $imageName);

        Product::create([
            'product_name' => $request->product_name,
            'price'        => $request->price,
            'category_id'  => $request->category_id,
            'image'        => $imageName,
        ]);

        return back()->with('success', 'Product added successfully!');
    }

    // 5. حذف منتج (مع حذف صورته من المجلد)
    public function deleteProduct($id) {
        $product = Product::findOrFail($id);

        // مسار الصورة في المجلد
        $imagePath = public_path('images/' . $product->image);

        // إذا كانت الصورة موجودة فعلياً في المجلد قم بحذفها
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $product->delete();
        return back()->with('success', 'Product and its image deleted successfully!');
    }
}
