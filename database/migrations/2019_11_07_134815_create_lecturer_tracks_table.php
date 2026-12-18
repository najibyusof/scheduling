
<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLecturerTracksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lecturer_tracks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('lecturer_track_code')->nullable();
            $table->string('lecturer_track_name')->nullable();
            $table->string('lecturer_track_grade')->nullable();
            $table->unsignedBigInteger('lecturer_track_faculty_id')->nullable();
            $table->integer('hour_per_day')->nullable();
            $table->integer('hour_per_week')->nullable();
            $table->timestamps();

            $table->foreign('lecturer_track_faculty_id')->references('id')->on('zone');
        });
        Schema::create('lecturer_track_block_slots', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lecturer_track_id')->nullable();
            $table->unsignedBigInteger('day_id')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->char('allday',1)->default('Y');
            $table->timestamps();

            $table->foreign('day_id')->references('id')->on('calendar_day');
            $table->foreign('lecturer_track_id')->references('id')->on('lecturer_tracks');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leturer_track_block_slots');
        Schema::dropIfExists('leturer_tracks');
    }
}
