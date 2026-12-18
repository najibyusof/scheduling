<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamSlotWeekendsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_slot_weekends', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('exam_time_slot_id');
            $table->unsignedBigInteger('weekend_id');
            $table->timestamps();

            $table->foreign('exam_time_slot_id')->references('id')->on('exam_time_slots');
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
        Schema::dropIfExists('exam_slot_weekends');
    }
}
