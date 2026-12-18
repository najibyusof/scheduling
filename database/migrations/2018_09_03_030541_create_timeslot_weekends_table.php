<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTimeslotWeekendsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('timeslot_weekends', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('timeslot_id');
            $table->unsignedBigInteger('weekend_id');
            $table->timestamps();

            $table->foreign('timeslot_id')->references('id')->on('timeslot');
            $table->foreign('weekend_id')->references('id')->on('calendar_day');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('timeslot_weekends');
    }
}
