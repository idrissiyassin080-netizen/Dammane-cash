<?php

namespace Database\Seeders;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Pest\Support\Str;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ahmed = User::where('email', 'ahmed@gmail.com')->first();
        $sara = User::where('email', 'sara@gmail.com')->first();

        if ($ahmed && $sara) {
            // 1. عملية تحويل من أحمد لسارة
            Transaction::create([
                'reference' => 'DC-' . strtoupper(Str::random(10)),
                'sender_id' => $ahmed->id,
                'receiver_id' => $sara->id,
                'type' => 'transfer',
                'amount' => 500.00,
                'status' => 'completed',
                'description' => 'تحويل عائلي'
            ]);

            // 2. عملية دفع فاتورة كهرباء (أحمد)
            Transaction::create([
                'reference' => 'BILL-' . strtoupper(Str::random(10)),
                'sender_id' => $ahmed->id,
                'receiver_id' => null, // شركة الكهرباء ليست مستخدما
                'type' => 'payment',
                'amount' => 150.75,
                'status' => 'completed',
                'description' => 'ADREE - فاتورة الكهرباء'
            ]);

            // 3. عملية تحويل من سارة لأحمد (رد دين)
            Transaction::create([
                'reference' => 'DC-' . strtoupper(Str::random(10)),
                'sender_id' => $sara->id,
                'receiver_id' => $ahmed->id,
                'type' => 'transfer',
                'amount' => 50.00,
                'status' => 'completed',
                'description' => 'خلاص قهوة'
            ]);
        }
    }
}
