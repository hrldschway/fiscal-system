<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddResponsibilityCenterTypeIdColumnToResponsibilityCentersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('responsibility_centers', function (Blueprint $table) {
            $table->unsignedBigInteger('responsibility_center_type_id')->nullable()->after('id');

            $table->foreign('responsibility_center_type_id')->references('id')->on('responsibility_center_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('responsibility_centers', function (Blueprint $table) {
            $table->dropForeign(['responsibility_center_type_id']);
            $table->dropColumn('responsibility_center_type_id');
        });
    }
}
