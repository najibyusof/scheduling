<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateZoneBuildingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('zone_buildings', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('buildingzone_id');
            $table->unsignedBigInteger('building_id');
            $table->timestamps();

            $table->foreign('buildingzone_id')->references('id')->on('building_zones');
            $table->foreign('building_id')->references('id')->on('building');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('zone_buildings');
    }
}
