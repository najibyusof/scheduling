<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamTimeSlotDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_time_slot_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('exam_time_slots_id');
            $table->unsignedBigInteger('day_id');
            $table->time('start_time');
            $table->timestamps();

            $table->foreign('exam_time_slots_id')->references('id')->on('exam_time_slots');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('exam_time_slot_details');
    }
}
