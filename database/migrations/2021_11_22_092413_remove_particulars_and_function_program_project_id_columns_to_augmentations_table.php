<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveParticularsAndFunctionProgramProjectIdColumnsToAugmentationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('augmentations', function (Blueprint $table) {
            $table->dropForeign('augmentations_function_program_project_id_foreign');
            $table->dropColumn('function_program_project_id', 'particulars');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('augmentations', function (Blueprint $table) {
            $table->foreignId('function_program_project_id')->after('responsibility_center_id');
            $table->string('particulars')->after('chart_of_account_id');

            $table->foreign('function_program_project_id')->references('id')->on('function_program_projects');
        });
    }
}
