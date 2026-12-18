<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExaminationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('examinations', function (Blueprint $table) {
            $table->string('examinations_id',15)->primary();
            $table->string('name',50);
            $table->text('description')->nullable();
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('program_id');
            $table->string('academic_calendar_activity_id',15);
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedBigInteger('exam_time_slot_id');
            $table->string('created_by');
            $table->timestamps();

            $table->foreign('campus_id')->references('id')->on('campus');
            $table->foreign('program_id')->references('id')->on('program');
            $table->foreign('academic_calendar_activity_id')->references('academic_calendar_activity_id')->on('academic_calendar_activity');
            $table->foreign('exam_time_slot_id')->references('id')->on('exam_time_slots');
            $table->foreign('created_by')->references('users_id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('examinations');
    }
}
