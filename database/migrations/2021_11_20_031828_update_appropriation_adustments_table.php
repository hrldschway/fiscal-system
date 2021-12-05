<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAppropriationAdustmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('appropriation_adjustments', function (Blueprint $table) {
            $table->unsignedBigInteger('responsibility_center_id')->nullable()->after('chart_of_account_id');
            $table->year('year')->nullable()->after('responsibility_center_id');

            $table->foreign('responsibility_center_id')->references('id')->on('responsibility_centers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('appropriation_adjustments', function (Blueprint $table) {
            $table->dropForeign(['responsibility_center_id']);
            $table->dropColumn('responsibility_center_id');
            $table->dropColumn('year');
        });
    }
}
