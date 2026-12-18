<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClassLecturerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('class_lecturer', function (Blueprint $table) {
            $table->increments('id');
            $table->string('users_id')->nullable();
            $table->unsignedBigInteger('classes_id')->nullable();
            $table->unsignedBigInteger('start_week')->nullable();
            $table->unsignedBigInteger('end_week')->nullable();
            $table->timestamps();

            $table->foreign('users_id')->references('users_id')->on('users');
            $table->foreign('classes_id')->references('id')->on('classes');
            $table->foreign('start_week')->references('id')->on('lecturer_week');
            $table->foreign('end_week')->references('id')->on('lecturer_week');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('class_lecturer');
    }
}
