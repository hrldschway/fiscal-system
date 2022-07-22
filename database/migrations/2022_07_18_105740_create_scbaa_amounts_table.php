<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScbaaAmountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scbaa_amounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scbaa_id');
            $table->decimal('original', 16, 2)->nullable();
            $table->decimal('final', 16, 2)->nullable();
            $table->decimal('original_final_difference', 16, 2)->nullable();
            $table->decimal('actual_amount', 16, 2)->nullable();
            $table->decimal('final_actual_amount_difference', 16, 2)->nullable();
            $table->timestamps();

            $table->foreign('scbaa_id')->references('id')->on('scbaa');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scbaa_amounts');
    }
}
