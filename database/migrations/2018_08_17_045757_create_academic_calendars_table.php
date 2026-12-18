<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAcademicCalendarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('academic_calendar', function (Blueprint $table) {
            $table->string('academic_calendar_id',15)->primary();
            $table->string('academic_calendar_name',200);
            $table->text('academic_calendar_description');
            $table->integer('academic_calendar_year');
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('academic_session_id');
            $table->unsignedBigInteger('status_id')->default(1);
            $table->char('isActive',1)->default('Y');
            $table->timestamps();

            $table->foreign('academic_session_id')->references('id')->on('academic_session');
            $table->foreign('status_id')->references('id')->on('status');
            $table->foreign('program_id')->references('id')->on('program');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('academic_calendar');
    }
}
