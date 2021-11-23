<?php

use App\Enums\AroState;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateColumnToAllotmentReleaseOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('allotment_release_order_items', function (Blueprint $table) {
            $table->dropColumn('is_approved');
            $table->string('state')->default(AroState::FOR_APPROVAL)->after('balance_appropriation');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('allotment_release_order_items', function (Blueprint $table) {
            $table->boolean('is_approved')->after('balance_appropriation');
            $table->dropColumn('state');
        });
    }
}
