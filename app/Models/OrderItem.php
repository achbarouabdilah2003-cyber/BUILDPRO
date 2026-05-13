<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    // 1. تحديد اسم الجدول في قاعدة البيانات
    protected $table = 'order_items';

    // 2. تحديد الحقول التي يسمح لارافيل بتعبئتها
    protected $fillable = [
        'order_id', 
        'product_id', 
        'quantity', 
        'price'
    ];

    // 3. إيقاف التوقيتات التلقائية (لأننا لم نضفها في SQL)
    public $timestamps = false;

    // 4. علاقة الربط مع الموديل المنتج (اختياري لكن مفيد جداً)
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
