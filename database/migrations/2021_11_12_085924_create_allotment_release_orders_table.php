<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllotmentReleaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('allotment_release_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fund_code_id')->nullable();
            $table->foreignId('function_program_project_id');
            $table->foreignId('responsibility_center_id');
            $table->string('appropriation_source_type');
            $table->date('date_of_issue');
            $table->string('purpose');
            $table->text('notes');
            $table->timestamps();

            $table->foreign('function_program_project_id')->references('id')->on('function_program_projects');
            $table->foreign('responsibility_center_id')->references('id')->on('responsibility_centers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('allotment_release_orders');
    }
}
