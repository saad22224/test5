<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('parent_phone')->nullable();
            $table->date('subscription_date');
            $table->string('national_id');
            $table->decimal('total_amount', 10, 2);
            $table->decimal('paid_amount', 10, 2);
            $table->decimal('remaining_amount', 10, 2);
            $table->decimal('deposit_amount', 10, 2);
            $table->enum('status', ['نشط', 'منسحب']);
            $table->enum('requirements', ['استلم', 'لا', 'جزء']);
            $table->string('image')->nullable();

            $table->foreignId('batch_id')->constrained()->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
