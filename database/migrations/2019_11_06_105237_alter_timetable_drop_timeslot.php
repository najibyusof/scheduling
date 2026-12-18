<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTimetableDropTimeslot extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('timetables', function (Blueprint $table) {
            $table->dropForeign(['timeslot_id']);
            $table->dropColumn('timeslot_id');
            $table->dropColumn('timetabletype');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('timetables', function (Blueprint $table) {
            $table->unsignedBigInteger('timeslot_id')->after('end_date')->nullable();
            $table->string('timetabletype',191)->after('academicsession_id')->nullable();
            $table->foreign('timeslot_id')->references('id')->on('timeslot');
        });
    }
}
