<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAcademicCalendarActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('academic_calendar_activity', function (Blueprint $table) {
            $table->string('academic_calendar_activity_id',15)->primary();
            $table->string('academic_calendar_id',15);
            $table->string('academic_calendar_activity_name',100);
            $table->text('academic_calendar_activity_description');
            $table->unsignedBigInteger('activity_type_id')->references('id')->on('activity_type');
            $table->unsignedBigInteger('event_owner_id')->references('id')->on('event_owner');
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();

            $table->foreign('academic_calendar_id')->references('academic_calendar_id')->on('academic_calendar');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('academic_calendar_activity');
    }
}
