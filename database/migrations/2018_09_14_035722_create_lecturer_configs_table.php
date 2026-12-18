<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLecturerConfigsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lecturer_configs', function (Blueprint $table) {
            $table->string('lecturer_configs_id',15)->primary();
            $table->string('lecturer_id',15);
            $table->integer('max_hour_day');
            $table->integer('max_hour_week');
            $table->char('backtoback',1)->default('N');
            $table->timestamps();

            $table->foreign("lecturer_id")->references("users_id")->on("users");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lecturer_configs');
    }
}
