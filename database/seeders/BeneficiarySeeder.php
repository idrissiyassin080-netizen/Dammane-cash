<?php

namespace Database\Seeders;

use App\Models\Beneficiary;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BeneficiarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ahmed = User::where('email', 'ahmed@gmail.com')->first();
    $sara = User::where('email', 'sara@gmail.com')->first();

    if ($ahmed && $sara) {
        Beneficiary::create([
            'user_id' => $ahmed->id,
            'beneficiary_id' => $sara->id,
            'nickname' => 'سارة (أختي)'
        ]);
    }
    }
}
