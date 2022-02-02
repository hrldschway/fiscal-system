<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSourceColumnToAllotmentReleaseOrderItemTransactions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('allotment_release_order_item_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('source_id')->after('user_id')->nullable();
            $table->string('source_type')->after('source_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('allotment_release_order_item_transactions', function (Blueprint $table) {
            $table->dropColumn('source_id');
            $table->dropColumn('source_type');
        });
    }
}
