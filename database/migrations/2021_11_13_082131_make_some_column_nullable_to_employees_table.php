<?php

use App\Enums\Gender;
use App\Enums\Grade;
use App\Enums\JobState;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeSomeColumnNullableToEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->unsignedBigInteger('responsibility_center_id')->nullable()->change();
            $table->string('contact_number')->nullable()->change();
            $table->string('address')->nullable()->change();
            $table->string('gender')->nullable()->change();
            $table->string('job_title')->nullable()->change();
            $table->text('job_description')->nullable()->change();
            $table->string('job_state')->nullable()->change();
            $table->string('grade')->nullable()->change();

            $table->dropColumn('name');

            $table->string('first_name')->after('employee_number');
            $table->string('middle_name')->after('first_name')->nullable();
            $table->string('last_name')->after('middle_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->unsignedBigInteger('responsibility_center_id')->nullable(false)->change();
            $table->string('contact_number')->nullable(false)->change();
            $table->string('address')->nullable(false)->change();
            $table->string('gender')->default(Gender::OTHER())->nullable(false)->change();
            $table->string('job_title')->nullable(false)->change();
            $table->text('job_description')->nullable(false)->change();
            $table->string('job_state')->default(JobState::FULLTIME())->nullable(false)->change();
            $table->string('grade')->default(Grade::S1())->nullable(false)->change();

            $table->string('name')->after('employee_number');

            $table->dropColumn('first_name');
            $table->dropColumn('middle_name');
            $table->dropColumn('last_name');
        });
    }
}
