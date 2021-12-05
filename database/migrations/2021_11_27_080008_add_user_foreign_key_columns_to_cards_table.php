<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserForeignKeyColumnsToCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->unsignedBigInteger('accounting_user_id')->nullable()->after('responsibility_center_id');
            $table->unsignedBigInteger('treasury_user_id')->nullable()->after('accounting_user_id');

            $table->foreign('accounting_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('treasury_user_id')->references('id')->on('users')->onDelete('cascade');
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
            $table->dropForeign(['accounting_user_id']);
            $table->dropForeign(['treasury_user_id']);

            $table->dropColumn('accounting_user_id');
            $table->dropColumn('treasury_user_id');
        });
    }
}
