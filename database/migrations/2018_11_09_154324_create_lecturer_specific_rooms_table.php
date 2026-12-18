<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLecturerSpecificRoomsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lecturer_specific_rooms', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('lecturer_configs_id',15);
            $table->unsignedBigInteger('room_id');
            $table->text('reason');
            $table->timestamps();

            $table->foreign("lecturer_configs_id")->references("lecturer_configs_id")->on("lecturer_configs");
            $table->foreign("room_id")->references("id")->on("room");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lecturer_specific_rooms');
    }
}
