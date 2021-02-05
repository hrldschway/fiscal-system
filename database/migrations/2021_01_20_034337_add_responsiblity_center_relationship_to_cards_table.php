<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddResponsiblityCenterRelationshipToCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->unsignedBigInteger('responsibility_center_id')->nullable()->constrained()->after('account_code_id');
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
        Schema::table('cards', function (Blueprint $table) {
            $table->dropForeign('cards_responsibility_center_id_foreign');
            $table->dropColumn('responsibility_center_id');
        });
    }
}
