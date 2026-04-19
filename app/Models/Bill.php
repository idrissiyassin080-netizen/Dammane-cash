<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة (Mass Assignment)
     * بناءً على منطق الـ Controller الخاص بك
     */
    protected $fillable = [
        'user_id',    // معرف المستخدم صاحب الفاتورة
        'bill_type',  // نوع الفاتورة (كهرباء، ماء، إنترنت...)
        'amount',     // المبلغ
        'reference',  // رقم المرجع الفريد
        'status',     // حالة الفاتورة (paid, pending)
    ];

    /**
     * العلاقة العكسية: الفاتورة تنتمي لمستخدم واحد
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
