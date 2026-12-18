<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableStudyplanAddSlimId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('study_plans', function (Blueprint $table) {
            $table->unsignedBigInteger('slim_id')->nullable();
        });

        Schema::table('study_plan_details', function (Blueprint $table) {
            $table->unsignedBigInteger('slim_id')->nullable();
        });

        Schema::table('semester', function (Blueprint $table) {
            $table->unsignedBigInteger('slim_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('study_plans', function (Blueprint $table) {
            $table->dropColumn('slim_id');
        });

        Schema::table('study_plan_details', function (Blueprint $table) {
            $table->dropColumn('slim_id');
        });

        Schema::table('semester', function (Blueprint $table) {
            $table->dropColumn('slim_id');
        });
    }
}
