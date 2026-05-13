<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = ['fullname', 'phone', 'address', 'total_amount', 'status'];
    public $timestamps = false; // لأننا استعملنا created_at فقط في SQL
}
