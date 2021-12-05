<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppropriationAdjustmentTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appropriation_adjustment_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('appropriation_adjustment_id');
            $table->unsignedBigInteger('augmentation_id')->nullable();
            $table->decimal('amount', 16, 2);
            $table->string('state');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('appropriation_adjustment_id', 'appropriation_adjustment_id_foreign')->references('id')->on('appropriation_adjustments')->onDelete('cascade');
            $table->foreign('augmentation_id')->references('id')->on('augmentations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('appropriation_adjustment_transactions');
    }
}
