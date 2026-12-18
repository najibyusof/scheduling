<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBuildingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('building', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code',3);
            $table->string('name',50);
            $table->text('description');
            $table->unsignedBigInteger('zone_id')->nullable();
            $table->char('isActive',1)->default('Y');
            $table->timestamps();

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
        Schema::dropIfExists('building');
    }
}
