<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateChecklistTaskTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('checklist_task', function (Blueprint $table) {
            $table->id()->first();
            $table->foreignId('chart_of_account_id')->after('task_id');
            $table->foreignId('user_id')->after('chart_of_account_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('checklist_task', function (Blueprint $table) {
            $table->dropColumn('chart_of_account_id');
            $table->dropColumn('user_id');
        });
    }
}
