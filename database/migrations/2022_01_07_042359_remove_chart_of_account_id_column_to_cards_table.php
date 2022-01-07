<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveChartOfAccountIdColumnToCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->dropForeign('cards_chart_of_account_id_foreign');
            $table->dropColumn('chart_of_account_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->foreignId('chart_of_account_id')->nullable()->after('function_program_project_id');
            $table->foreign('chart_of_account_id')->references('id')->on('chart_of_accounts');
        });
    }
}
