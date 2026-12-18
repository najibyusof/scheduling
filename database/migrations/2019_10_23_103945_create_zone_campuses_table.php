<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateZoneCampusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('zone_campuses', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('zone_id');
            $table->timestamps();

            $table->foreign('campus_id')->references('id')->on('campus');
            $table->foreign('zone_id')->references('id')->on('zone');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('zone_campuses');
    }
}
