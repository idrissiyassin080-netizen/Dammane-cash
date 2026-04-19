<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicket extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'email',
        'subject',
        'message',
        'status', // 'open' أو 'closed' كما حددنا في الـ Migration
    ];

    /**
     * علاقة التذكرة بالمستخدم (كل تذكرة تنتمي لمستخدم واحد)
     * ستفيدك في عرض "Admin Damane" أو أي مستخدم آخر في التقارير.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * "Scope" اختياري لتسهيل جلب التذاكر المفتوحة فقط في لوحة التحكم.
     */
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }
}
