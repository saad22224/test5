<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('batches', function (Blueprint $table) {
            $table->decimal('requirements_price', 10, 2)->default(0);
            $table->decimal('certificate_price', 10, 2)->default(0);
            $table->decimal('lost_card_price', 10, 2)->default(0);
        });
    }
    
    public function down()
    {
        Schema::table('batches', function (Blueprint $table) {
            $table->dropColumn([
                'requirements_price',
                'certificate_price',
                'lost_card_price'
            ]);
        });
    }
};    
