<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChartOfAccountIdColumnToCompletedChecklistsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('completed_checklists', function (Blueprint $table) {
            $table->foreignId('chart_of_account_id')->after('card_id')->nullable();
            $table->foreign('chart_of_account_id')->references('id')->on('chart_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('completed_checklists', function (Blueprint $table) {
            $table->dropForeign('completed_checklists_chart_of_account_id_foreign');
            $table->dropColumn('chart_of_account_id');
        });
    }
}
