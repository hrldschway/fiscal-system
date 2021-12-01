<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAllotmentReleaseOrderItemIdColumnToAugmentationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('augmentations', function (Blueprint $table) {
            $table->foreignId('allotment_release_order_item_id')->nullable()->after('appropriation_source_id');
            $table->foreign('allotment_release_order_item_id')->references('id')->on('allotment_release_order_items');
            $table->foreignId('appropriation_source_id')->nullable()->change();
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
            $table->dropForeign('augmentations_allotment_release_order_item_id_foreign');
            $table->dropColumn('allotment_release_order_item_id');
        });
    }
}
