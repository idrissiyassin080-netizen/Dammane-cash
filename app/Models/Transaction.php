<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
   
    'reference', 'sender_id', 'receiver_id', 
    'type', 'amount', 'fee', 'status', 'description'
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
    // أضف هذه الدالة لإصلاح الخطأ في الصورة
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
