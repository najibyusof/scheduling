<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLecturerTrackConfigTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lecturer_track_config', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('config_id')->nullable();
            $table->unsignedBigInteger('track_id')->nullable();
            $table->timestamps();

            $table->foreign('config_id')->references('lecturer_configs_id')->on('lecturer_configs');
            $table->foreign('track_id')->references('id')->on('lecturer_tracks');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lecturer_track_config');
    }
}
