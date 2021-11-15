<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllotmentReleaseOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('allotment_release_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('allotment_release_order_id');
            $table->foreignId('chart_of_account_id');
            $table->foreignId('appropriation_adjustment_id');
            $table->decimal('total_appropriation')->default(0);
            $table->decimal('reserved')->default(0);
            $table->decimal('net_program')->default(0);
            $table->decimal('prior_release')->default(0);
            $table->decimal('present_release')->default(0);
            $table->decimal('total_release')->default(0);
            $table->decimal('balance_appropriation');
            $table->timestamps();

            $table->foreign('allotment_release_order_id')->references('id')->on('allotment_release_orders');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('allotment_release_order_items');
    }
}
