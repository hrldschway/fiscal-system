<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllotmentReleaseOrderItemTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('allotment_release_order_item_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('allotment_release_order_item_id');
            $table->unsignedBigInteger('user_id');
            $table->decimal('amount', 16, 2);
            $table->string('state');
            $table->timestamps();

            $table->foreign('allotment_release_order_item_id', 'allotment_release_order_item_id_foreign')->references('id')->on('allotment_release_order_items')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('allotment_release_order_item_transactions');
    }
}
