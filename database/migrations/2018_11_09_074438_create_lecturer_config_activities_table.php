<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLecturerConfigActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lecturer_config_activities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('lecturer_configs_id');
            $table->unsignedBigInteger('class_activity_id');
            $table->timestamps();

            $table->foreign("class_activity_id")->references("id")->on("class_activities");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lecturer_config_activities');
    }
}
