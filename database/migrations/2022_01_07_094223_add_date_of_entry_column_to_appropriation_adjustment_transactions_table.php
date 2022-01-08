<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDateOfEntryColumnToAppropriationAdjustmentTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('appropriation_adjustment_transactions', function (Blueprint $table) {
            $table->date('date_of_entry')->after('augmentation_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('appropriation_adjustment_transactions', function (Blueprint $table) {
            $table->dropColumn('date_of_entry');
        });
    }
}
