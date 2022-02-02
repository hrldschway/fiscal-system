<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSaaobReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('saaob_reports', function (Blueprint $table) {
            $table->id();
			$table->unsignedBigInteger('chart_of_account_id')->nullable();
			$table->unsignedBigInteger('responsibility_center_id');
			$table->year('year');
			$table->decimal('appropriation', 16, 2)->default(0);
			$table->decimal('allotment', 16, 2)->default(0);
			$table->decimal('obligations', 16, 2)->default(0);
			$table->timestamps();
            
            $table->foreign('chart_of_account_id')->references('id')->on('chart_of_accounts')->onDelete('cascade');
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
        Schema::dropIfExists('saaob_reports');
    }
}
