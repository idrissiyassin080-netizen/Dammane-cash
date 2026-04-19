<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\SupportTicket;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function wallet()
{
    // كل مستخدم لديه محفظة واحدة فقط
    return $this->hasOne(Wallet::class);
}

// علاقة: العمليات التي قام المستخدم بإرسالها
    public function sentTransactions()
    {
        return $this->hasMany(Transaction::class, 'sender_id');
    }

    // علاقة: العمليات التي استقبلها المستخدم
    public function receivedTransactions()
    {
        return $this->hasMany(Transaction::class, 'receiver_id');
    }

    // دالة لجلب كل العمليات (إرسال واستقبال) مرتبة
    public function allTransactions()
    {
        return Transaction::where('sender_id', $this->id)
                          ->orWhere('receiver_id', $this->id)
                          ->latest();
    }
    public function beneficiaries()
{
    return $this->hasMany(Beneficiary::class);
}

public function bills()
{
    return $this->hasMany(Bill::class);
}

    public function supportTickets() {
    return $this->hasMany(SupportTicket::class);
}
}
