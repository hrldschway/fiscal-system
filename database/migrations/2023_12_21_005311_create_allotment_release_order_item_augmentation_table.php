<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllotmentReleaseOrderItemAugmentationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('allotment_release_order_item_augmentation', function (Blueprint $table) {
            $table->foreignId('allotment_release_order_item_id');
            $table->foreignId('augmentation_id');
            $table->decimal('amount', 16, 2);
            $table->foreign('allotment_release_order_item_id', 'aroi_augmentation_aroi_id')->references('id')
                ->on('allotment_release_order_items')->onDelete('cascade');
            $table->foreign('augmentation_id', 'aroi_augmentation_augmentation_id')->references('id')
                ->on('augmentations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('allotment_release_order_item_augmentation');
    }
}
