<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScbaaSupplementalAmountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scbaa_supplemental_amounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scbaa_id');
            $table->foreignId('scbaa_supplemental_id');
            $table->string('type');
            $table->decimal('amount', 16, 2)->nullable();
            $table->timestamps();

            $table->foreign('scbaa_id')->references('id')->on('scbaa');
            $table->foreign('scbaa_supplemental_id')->references('id')->on('scbaa_supplementals');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scbaa_supplemental_amounts');
    }
}
