<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropColumnsToAppropriationAdjustmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('appropriation_adjustments', function (Blueprint $table) {
            $table->dropColumn('particulars');
            $table->dropColumn('reference');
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
            $table->string('particulars')->after('appropriation_source_id');
            $table->string('reference')->after('date_of_entry');
        });
    }
}
