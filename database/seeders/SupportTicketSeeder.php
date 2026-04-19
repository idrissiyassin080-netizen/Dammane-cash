<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SupportTicket;
use App\Models\User;

class SupportTicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. حالة مستخدم محظور (بدون user_id - مثل سارة)
        SupportTicket::create([
            'user_id' => null,
            'email'   => 'sara@gmail.com',
            'subject' => 'اعتراض على حظر الحساب',
            'message' => 'أريد منكم رفع الحظر عن حسابي البنكي في أقرب وقت ممكن.',
            'status'  => 'open',
        ]);

        // 2. حالة مستخدم عادي مسجل (لديه user_id)
        $user = User::first(); // سيأخذ أول مستخدم موجود في قاعدة بياناتك
        if ($user) {
            SupportTicket::create([
                'user_id' => $user->id,
                'email'   => $user->email,
                'subject' => 'تأخر في عملية إرسال',
                'message' => 'لقد قمت بعملية تحويل ولم تصل للطرف الآخر حتى الآن.',
                'status'  => 'open',
            ]);
        }

        // 3. حالة تذكرة مغلقة (Resolved)
        SupportTicket::create([
            'user_id' => null,
            'email'   => 'test_user@gmail.com',
            'subject' => 'استفسار عن الرسوم',
            'message' => 'كم هي الرسوم المفروضة على عمليات السحب؟',
            'status'  => 'closed',
        ]);
    }
}
