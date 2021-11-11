<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppropriationAdjustmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appropriation_adjustments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('appropriation_source_id');
            $table->string('particulars');
            $table->date('date_of_entry');
            $table->string('reference')->nullable();
            $table->string('account_code');
            $table->string('object_of_expenditures');
            $table->decimal('amount', 16, 2);
            $table->timestamps();
            
            $table->foreign('appropriation_source_id')->references('id')->on('appropriation_sources')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('appropriation_adjustments');
    }
}
