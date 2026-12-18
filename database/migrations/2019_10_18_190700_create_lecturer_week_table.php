<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLecturerWeekTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lecturer_week', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('academic_session_id')->nullable();
            $table->string('lecturer_week_name')->nullable();
            $table->date('lecturer_week_start_date')->nullable();
            $table->date('lecturer_week_end_date')->nullable();
            $table->timestamps();

            $table->foreign('academic_session_id')->references('id')->on('academic_session');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lecturer_week');
    }
}
