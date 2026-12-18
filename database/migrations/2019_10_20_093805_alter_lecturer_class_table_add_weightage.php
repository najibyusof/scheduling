<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterLecturerClassTableAddWeightage extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('class_lecturer', function (Blueprint $table) {
            $table->float('weightage')->nullable()->after('end_week');
        });
        Schema::table('classes', function (Blueprint $table) {
            $table->dropForeign(['lecturer_id']);
            $table->dropColumn('lecturer_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->string('lecturer_id',15)->after('study_mode_id')->nullable();
            $table->foreign('lecturer_id')->references('users_id')->on('users');
        });
        Schema::table('class_lecturer', function (Blueprint $table) {
            $table->dropColumn('weightage');
        });
    }
}
