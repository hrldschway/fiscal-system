<?php

use App\Enums\CardState;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->morphs('payeeable');
            $table->string('office')->nullable();
            $table->string('address')->nullable();
            $table->unsignedBigInteger('function_program_project_id');
            $table->unsignedBigInteger('account_code_id');
            $table->text('remarks')->nullable();
            $table->decimal('amount');
            $table->string('state')->default(CardState::INPROGRESS);
            $table->timestamps();

            $table->foreign('function_program_project_id')->references('id')->on('function_program_projects')->onDelete('cascade');
            $table->foreign('account_code_id')->references('id')->on('account_codes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cards');
    }
}
