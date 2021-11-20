<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReceivedDateColumnsToCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->date('accounting_received_date')->nullable()->after('state');
            $table->date('treasury_received_date')->nullable()->after('accounting_received_date');
            $table->year('year')->nullable()->after('treasury_received_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->dropColumn('accounting_received_date');
            $table->dropColumn('treasury_received_date');
            $table->dropColumn('year');
        });
    }
}
