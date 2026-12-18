<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTimetableSpacesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('timetable_spaces', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('timetables_id',15);
            $table->unsignedBigInteger('room_id');
            $table->timestamps();

            $table->foreign('timetables_id')->references('timetables_id')->on('timetables');
            $table->foreign('room_id')->references('id')->on('room');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('timetable_spaces');
    }
}
