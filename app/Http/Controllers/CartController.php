<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; 
use App\Models\Order; // تأكد من استدعاء موديل الطلبات

class CartController extends Controller
{
    // 1. وظيفة عرض صفحة السلة
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    // 2. وظيفة إضافة المنتجات عبر AJAX
    public function add(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                "name" => $product->product_name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'status' => 'success',
            'cart_count' => array_sum(array_column($cart, 'quantity'))
        ]);
    }

    // 3. وظيفة حذف منتج من السلة
    public function remove(Request $request)
    {
        $cart = session()->get('cart');
        
        if(isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);
        }

        $total = 0;
        if($cart) {
            foreach($cart as $item) { 
                $total += $item['price'] * $item['quantity']; 
            }
        }

        return response()->json([
            'status' => 'success',
            'cart_count' => count((array)$cart),
            'total' => number_format($total, 2)
        ]);
    }

    // 4. وظيفة إتمام الطلب (حفظ البيانات في قاعدة البيانات)
    public function placeOrder(Request $request)
    {
        // التحقق من صحة البيانات القادمة من Checkout
        $request->validate([
            'fullname' => 'required',
            'phone'    => 'required',
            'address'  => 'required',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'سلتك فارغة!');
        }

        // حساب إجمالي المبلغ
        $total = 0;
        foreach($cart as $details) {
            $total += $details['price'] * $details['quantity'];
        }

        // إنشاء الطلب في جدول orders
        $order = Order::create([
            'fullname'     => $request->fullname,
            'phone'        => $request->phone,
            'address'      => $request->address,
            'total_amount' => $total,
            'status'       => 'pending'
        ]);

        // إفراغ السلة من الجلسة (Session)
        session()->forget('cart');

        // التوجيه لصفحة الرئيسية مع رسالة نجاح
        return redirect()->route('home')->with('success', 'تم إرسال طلبك بنجاح! سنتصل بك قريباً.');
    }
}
