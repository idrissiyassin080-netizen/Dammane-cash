<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
    
        // 1. إنشاء حساب المدير (Admin)
        $admin = User::create([
            'name' => 'Admin Damane',
            'email' => 'admin@damane.com',
            'phone' => '0600000000',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
        // المدير لا يحتاج محفظة بالضرورة، لكن يمكن إنشاؤها إذا أردت
        $admin->wallet()->create(['balance' => 0]);

        // 2. إنشاء حساب زبون أول (Customer 1) مع رصيد تجريبي
        $user1 = User::create([
            'name' => 'Ahmed Amine',
            'email' => 'ahmed@gmail.com',
            'phone' => '0611223344',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'transaction_pin' => Hash::make('1234'), // رمز العمليات
        ]);
        $user1->wallet()->create([
            'balance' => 5000.00, // رصيد 5000 درهم للتجربة
            'currency' => 'MAD'
        ]);

        // 3. إنشاء حساب زبون ثاني (Customer 2) لاستقبال التحويلات
        $user2 = User::create([
            'name' => 'Sara Ali',
            'email' => 'sara@gmail.com',
            'phone' => '0655667788',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);
        $user2->wallet()->create([
            'balance' => 100.00,
            'currency' => 'MAD'
        ]);
    }
    }

