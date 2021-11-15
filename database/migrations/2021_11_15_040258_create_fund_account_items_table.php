<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFundAccountItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fund_account_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fund_account_id');
            $table->unsignedBigInteger('function_program_project_id');
            $table->unsignedBigInteger('responsibility_center_id');
            $table->timestamps();

            $table->foreign('fund_account_id')->references('id')->on('fund_accounts')->onDelete('cascade');
            $table->foreign('function_program_project_id')->references('id')->on('function_program_projects')->onDelete('cascade');
            $table->foreign('responsibility_center_id')->references('id')->on('responsibility_centers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('fund_account_items');
    }
}
