<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTimetablecoursesAddTimeslot extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('timetable_courses', function (Blueprint $table) {
            $table->unsignedBigInteger('timeslot_id')->after('subject_id')->nullable();
            $table->foreign('timeslot_id')->references('id')->on('timeslot');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('timetable_courses', function (Blueprint $table) {
            $table->dropForeign(['timeslot_id']);
            $table->dropColumn('timeslot_id');
        });
    }
}
