<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique(); // كود العملية (مثلاً: DC-123456)
            $table->foreignId('sender_id')->nullable()->constrained('users'); 
            $table->foreignId('receiver_id')->nullable()->constrained('users');
            $table->enum('type', ['deposit', 'withdrawal', 'transfer', 'payment']);
            $table->decimal('amount', 15, 2);
            $table->decimal('fee', 15, 2)->default(0.00); // عمولة الخدمة
            $table->enum('status', ['pending', 'completed', 'failed', 'cancelled'])->default('pending');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
