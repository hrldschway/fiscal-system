<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsToChartOfAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('allotment_class_id')->nullable()->after('id');
            $table->unsignedBigInteger('revision_id')->nullable()->after('allotment_class_id');

            $table->foreign('allotment_class_id')->references('id')->on('allotment_classes')->onDelete('cascade');
            $table->foreign('revision_id')->references('id')->on('revisions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->dropForeign(['allotment_class_id']);
            $table->dropColumn('allotment_class_id');
            $table->dropForeign(['revision_id']);
            $table->dropColumn('revision_id');
        });
    }
}
