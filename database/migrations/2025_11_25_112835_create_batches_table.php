<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->decimal('annual_price', 10, 2); // جديد
            $table->decimal('periodic_amount', 10, 2)->nullable(); // جديد
            $table->integer('period_months')->nullable(); // جديد
            $table->timestamps();
        });
        
        
    }

    public function down(): void
    {
        Schema::dropIfExists('batches'); // بدل 'branches'
    }
    
};
