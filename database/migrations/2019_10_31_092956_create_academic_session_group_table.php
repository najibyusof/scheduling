<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAcademicSessionGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('academic_session_group', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('academic_session_group_name')->nullable();
            $table->string('academic_session_group_desc')->nullable();
            $table->char('isActive',1)->default('Y');
            $table->timestamps();
        });
        Schema::table('academic_session', function (Blueprint $table) {
            $table->dropForeign(['delivery_period_group_id']);
            $table->renameColumn('delivery_period_group_id','academic_session_group_id');
            $table->foreign('academic_session_group_id')->references('id')->on('academic_session_group');
        });
        Schema::dropIfExists('delivery_period_group');

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('delivery_period_group', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('delivery_period_code')->nullable();
            $table->string('delivery_period_name')->nullable();
            $table->timestamps();
        });

        Schema::table('academic_session', function (Blueprint $table) {
            $table->dropForeign(['academic_session_group_id']);
            $table->renameColumn('academic_session_group_id','delivery_period_group_id');

            $table->foreign('delivery_period_group_id')->references('id')->on('delivery_period_group');
        });
        Schema::dropIfExists('academic_session_group');
    }
}
