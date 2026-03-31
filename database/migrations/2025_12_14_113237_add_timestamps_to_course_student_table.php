<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('course_student', function (Blueprint $table) {
            $table->timestamps(); // يضيف created_at و updated_at
        });
    }

    public function down()
    {
        Schema::table('course_student', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};