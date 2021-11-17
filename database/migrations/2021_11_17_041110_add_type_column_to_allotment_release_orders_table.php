<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypeColumnToAllotmentReleaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('allotment_release_orders', function (Blueprint $table) {
            $table->string('type')->nullable()->after('notes');
            $table->string('aro_number')->nullable()->after('type');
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
            $table->dropColumn('type');
            $table->dropColumn('aro_number');
        });
    }
}
