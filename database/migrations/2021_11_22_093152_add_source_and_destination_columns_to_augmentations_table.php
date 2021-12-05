<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSourceAndDestinationColumnsToAugmentationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('augmentations', function (Blueprint $table) {
            $table->dropForeign('augmentations_responsibility_center_id_foreign');
            $table->dropForeign('augmentations_chart_of_account_id_foreign');
            $table->renameColumn('responsibility_center_id', 'source_responsibility_center_id');
            $table->renameColumn('chart_of_account_id', 'source_chart_of_account_id');
            $table->foreign('source_responsibility_center_id')->references('id')->on('responsibility_centers');
            $table->foreign('source_chart_of_account_id')->references('id')->on('chart_of_accounts');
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
            $table->dropForeign('augmentations_source_responsibility_center_id_foreign');
            $table->dropForeign('augmentations_source_chart_of_account_id_foreign');
            $table->renameColumn('source_responsibility_center_id', 'responsibility_center_id');
            $table->renameColumn('source_chart_of_account_id', 'chart_of_account_id');
            $table->foreign('responsibility_center_id')->references('id')->on('responsibility_centers');
            $table->foreign('chart_of_account_id')->references('id')->on('chart_of_accounts');
        });
    }
}
