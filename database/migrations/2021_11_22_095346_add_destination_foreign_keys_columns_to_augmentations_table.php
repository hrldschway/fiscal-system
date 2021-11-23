<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDestinationForeignKeysColumnsToAugmentationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('augmentations', function (Blueprint $table) {
            $table->foreignId('destination_responsibility_center_id')->after('source_chart_of_account_id');
            $table->foreignId('destination_chart_of_account_id')->after('destination_responsibility_center_id');
            $table->foreign('destination_responsibility_center_id')->references('id')->on('responsibility_centers');
            $table->foreign('destination_chart_of_account_id')->references('id')->on('chart_of_accounts');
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
            $table->dropForeign('augmentations_destination_responsibility_center_id_foreign');
            $table->dropForeign('augmentations_destination_chart_of_account_id_foreign');
            $table->dropColumn('destination_responsibility_center_id');
            $table->dropColumn('destination_chart_of_account_id');
        });
    }
}
