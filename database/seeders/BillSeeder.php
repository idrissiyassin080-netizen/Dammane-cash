<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Bill;
use App\Models\User;

class BillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // جلب أول مستخدم لتجربة الفواتير عليه
        $user = User::first();

        if ($user) {
            Bill::create([
                'user_id' => $user->id,
                'bill_type' => 'Amendis - Électricité',
                'amount' => 150.00,
                'reference' => 'BILL-' . uniqid(),
                'status' => 'pending', // فاتورة غير مدفوعة للاختبار
            ]);

            Bill::create([
                'user_id' => $user->id,
                'bill_type' => 'Maroc Telecom - Internet',
                'amount' => 250.00,
                'reference' => 'BILL-' . uniqid(),
                'status' => 'pending',
            ]);
        }
    }
}
