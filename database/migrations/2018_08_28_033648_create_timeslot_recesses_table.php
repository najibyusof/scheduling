<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTimeslotRecessesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('timeslot_recess', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('timeslot_id');
            $table->unsignedBigInteger('day_id');
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();

            $table->foreign('day_id')->references('id')->on('calendar_day');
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
        Schema::dropIfExists('timeslot_recess');
    }
}
