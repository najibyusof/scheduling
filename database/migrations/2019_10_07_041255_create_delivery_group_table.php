<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDeliveryGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_period_group', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('delivery_period_code')->nullable();
            $table->string('delivery_period_name')->nullable();
            $table->timestamps();
        });

        Schema::table('academic_session', function (Blueprint $table) {
            $table->string('academic_session_code')->nullable()->after('id');
            $table->unsignedBigInteger('delivery_period_group_id')->nullable()->after('academic_session_description');

            $table->foreign('delivery_period_group_id')->references('id')->on('delivery_period_group');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('academic_session', function (Blueprint $table) {
            $table->dropForeign(['delivery_period_group_id']);
            $table->dropColumn('delivery_period_group_id');
            $table->dropColumn('academic_session_code');
        });

        Schema::dropIfExists('delivery_period_group');
    }
}
