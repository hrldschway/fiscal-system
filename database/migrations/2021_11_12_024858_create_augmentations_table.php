<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAugmentationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('augmentations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('responsibility_center_id');
            $table->unsignedBigInteger('function_program_project_id');
            $table->unsignedBigInteger('chart_of_account_id');
            $table->string('particulars');
            $table->date('date_entry');
            $table->string('reference_number');
            $table->timestamps();
            
            $table->foreign('responsibility_center_id')->references('id')->on('responsibility_centers')->onDelete('cascade');
            $table->foreign('function_program_project_id')->references('id')->on('function_program_projects')->onDelete('cascade');
            $table->foreign('chart_of_account_id')->references('id')->on('chart_of_accounts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('augmentations');
    }
}
