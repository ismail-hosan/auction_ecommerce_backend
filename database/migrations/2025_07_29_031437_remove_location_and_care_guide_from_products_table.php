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
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['country', 'city', 'address', 'care_guide']);
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('country');
            $table->string('city');
            $table->string('address');
            $table->text('care_guide')->nullable();
        });
    }
};
