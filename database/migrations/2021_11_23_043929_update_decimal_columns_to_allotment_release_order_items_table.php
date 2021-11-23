<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateDecimalColumnsToAllotmentReleaseOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('allotment_release_order_items', function (Blueprint $table) {
            $table->decimal('total_appropriation', 16, 2)->default(0)->change();
            $table->decimal('reserved', 16, 2)->default(0)->change();
            $table->decimal('net_program', 16, 2)->default(0)->change();
            $table->decimal('prior_release', 16, 2)->default(0)->change();
            $table->decimal('present_release', 16, 2)->default(0)->change();
            $table->decimal('total_release', 16, 2)->default(0)->change();
            $table->decimal('balance_appropriation', 16, 2)->change();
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
            $table->decimal('total_appropriation')->default(0)->change();
            $table->decimal('reserved')->default(0)->change();
            $table->decimal('net_program')->default(0)->change();
            $table->decimal('prior_release')->default(0)->change();
            $table->decimal('present_release')->default(0)->change();
            $table->decimal('total_release')->default(0)->change();
            $table->decimal('balance_appropriation')->change();
        });
    }
}
