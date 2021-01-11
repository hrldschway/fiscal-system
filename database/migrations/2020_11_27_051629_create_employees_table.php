<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\Gender;
use App\Enums\JobState;
use App\Enums\Grade;

class CreateEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('responsibility_center_id');
            $table->string('employee_number');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('contact_number');
            $table->string('address');
            $table->string('gender')->default(Gender::OTHER());
            $table->string('job_title');
            $table->text('job_description');
            $table->string('job_state')->default(JobState::FULLTIME());
            $table->string('grade')->default(Grade::S1());
            $table->timestamps();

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
        Schema::dropIfExists('employees');
    }
}
