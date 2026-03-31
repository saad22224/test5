<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('transactions')) {
            Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('student_id')->nullable();
                $table->unsignedBigInteger('batch_id')->nullable();
                $table->decimal('amount', 12, 2);
                $table->enum('type', ['income', 'expense']);
                $table->string('category');
                $table->text('notes')->nullable();
                $table->date('transaction_date');
                $table->timestamps();
    
                // العلاقات
                $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
                $table->foreign('student_id')->references('id')->on('students')->onDelete('set null');
                $table->foreign('batch_id')->references('id')->on('batches')->onDelete('set null');
            });
        }
    }
    

    public function down()
    {
        Schema::dropIfExists('transactions');
    }
}
