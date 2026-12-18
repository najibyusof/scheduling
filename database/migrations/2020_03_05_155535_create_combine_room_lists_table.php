<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCombineRoomListsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('combine_room_lists', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('room_id')->nullable();
            $table->unsignedBigInteger('combine_room_id')->nullable();
            $table->timestamps();

            $table->foreign('room_id')->references('id')->on('room');
            $table->foreign('combine_room_id')->references('id')->on('combine_room');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('combine_room_lists');
    }
}
