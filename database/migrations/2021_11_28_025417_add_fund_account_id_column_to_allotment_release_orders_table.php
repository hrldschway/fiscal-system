<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFundAccountIdColumnToAllotmentReleaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('allotment_release_orders', function (Blueprint $table) {
            $table->dropColumn('fund_code_id');
            $table->unsignedBigInteger('fund_account_id')->nullable()->after('id');

            $table->foreign('fund_account_id')->references('id')->on('fund_accounts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('allotment_release_orders', function (Blueprint $table) {
            $table->string('fund_code_id')->nullable()->after('id');

            $table->dropForeign(['fund_account_id']);
            $table->dropColumn('fund_account_id');
        });
    }
}
