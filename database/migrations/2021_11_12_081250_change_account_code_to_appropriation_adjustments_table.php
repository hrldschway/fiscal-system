<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeAccountCodeToAppropriationAdjustmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('appropriation_adjustments', function (Blueprint $table) {
            $table->dropColumn('account_code');
            $table->dropColumn('object_of_expenditures');

            $table->unsignedBigInteger('chart_of_account_id')->after('reference');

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
        Schema::table('appropriation_adjustments', function (Blueprint $table) {
            $table->string('account_code')->after('reference');
            $table->dropForeign(['chart_of_account_id']);
            $table->dropColumn('chart_of_account_id');
            $table->string('object_of_expenditures')->after('chart_of_account_id');
        });
    }
}
