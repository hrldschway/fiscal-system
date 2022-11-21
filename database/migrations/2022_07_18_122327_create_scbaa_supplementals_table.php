<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScbaaSupplementalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scbaa_supplementals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scbaa_root_id');
            $table->text('name');
            $table->year('year');
            $table->timestamps();

            $table->foreign('scbaa_root_id')->references('id')->on('scbaa_roots');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scbaa_supplementals');
    }
}
