<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTimeSlotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('timeslot', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('study_mode_id');
            $table->unsignedBigInteger('campus_id');
            $table->string('name',50);
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedBigInteger('start_day');
            $table->unsignedBigInteger('end_day');
            $table->integer('duration');
            $table->unsignedBigInteger('patern');
            $table->timestamps();
            $table->char('isActive',1)->default('Y');

            $table->foreign('start_day')->references('id')->on('calendar_day');
            $table->foreign('end_day')->references('id')->on('calendar_day');
            $table->foreign('campus_id')->references('id')->on('campus');
            $table->foreign('study_mode_id')->references('id')->on('study_modes');
            $table->foreign('patern')->references('id')->on('paterns');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('timeslot');
    }
}
