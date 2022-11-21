<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScbaaRootsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scbaa_roots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('precedent_root_id')->nullable();
            $table->string('name');
            $table->year('year');
            $table->timestamps();

            $table->foreign('precedent_root_id')->references('id')->on('scbaa_roots');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scbaa_roots');
    }
}
