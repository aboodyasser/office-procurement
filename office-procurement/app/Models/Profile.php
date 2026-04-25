<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    // هنا نضع الحقول التي يُسمح بتعبئتها (Mass Assignment)
    protected $fillable = [
        'user_id',
        'company_name',
        'phone',
        'address',
        'department'
    ];

    // هنا العلاقة: كل بروفايل يتبع لمستخدم واحد
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
