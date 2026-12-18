<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLecturerBlockSlotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lecturer_block_slots', function (Blueprint $table) {
            $table->string('lecturer_block_slots_id');
            $table->string('lecturer_configs_id')->references('lecturer_configs_id')->on('lecturer_configs');
            $table->unsignedBigInteger('day_id')->references('id')->on('calendar_day');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->char('allday',1)->default('Y');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lecturer_block_slots');
    }
}
