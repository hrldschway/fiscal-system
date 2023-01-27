<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAroNoColumnToAllotmentReleaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('allotment_release_orders', function (Blueprint $table) {
            $table->bigInteger('aro_no')->nullable()->after('id');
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
            $table->dropColumn('aro_no');
        });
    }
}
