<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
public $timestamps = false;

    // 1. أخبر لارافيل باسم جدولك الحقيقي (تأكد من الاسم في phpMyAdmin)
    protected $table = 'users'; 

    // 2. حدد الأعمدة التي يسمح بحفظ البيانات فيها
    protected $fillable = [
        'fullname', // استخدمنا fullname كما في صورتك
        'email',
        'password',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
    ];
}
