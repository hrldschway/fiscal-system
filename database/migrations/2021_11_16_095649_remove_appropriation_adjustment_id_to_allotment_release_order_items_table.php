<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveAppropriationAdjustmentIdToAllotmentReleaseOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('allotment_release_order_items', function (Blueprint $table) {
            $table->dropColumn('appropriation_adjustment_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('allotment_release_order_items', function (Blueprint $table) {
            $table->foreignId('appropriation_adjustment_id')->after('chart_of_account_id');
        });
    }
}
