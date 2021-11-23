<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAppropriationSourceIdAndAmountColumnsToAugmentationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('augmentations', function (Blueprint $table) {
            $table->foreignId('appropriation_source_id')->after('destination_chart_of_account_id');
            $table->decimal('amount', 16)->after('appropriation_source_id');
            $table->foreign('appropriation_source_id')->references('id')->on('appropriation_sources');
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
            $table->dropForeign('augmentations_appropriation_source_id_foreign');
            $table->dropColumn('appropriation_source_id', 'amount');
        });
    }
}
