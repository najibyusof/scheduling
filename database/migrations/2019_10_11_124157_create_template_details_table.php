<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTemplateDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('template_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('template_header_id');
            $table->unsignedBigInteger('day_id')->nullable();
            $table->unsignedBigInteger('slot_id')->nullable();
            $table->unsignedBigInteger('room_id')->nullable();
            $table->timestamps();

            $table->foreign("day_id")->references("id")->on("calendar_day");
            $table->foreign("slot_id")->references("id")->on("slots");
            $table->foreign("room_id")->references("id")->on("calendar_day");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('template_details');
    }
}
