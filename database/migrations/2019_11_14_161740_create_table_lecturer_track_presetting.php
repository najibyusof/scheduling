<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableLecturerTrackPresetting extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lecturer_track_presetting', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('lecturer_track_presetting_code');
            $table->string('lecturer_track_presetting_name');
            $table->timestamps();
        });

        Schema::table('lecturer_tracks', function (Blueprint $table) {
            $table->unsignedBigInteger('lecturer_track_presetting_id')->nullable();
            $table->foreign('lecturer_track_presetting_id')->references('id')->on('lecturer_track_presetting');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lecturer_tracks', function (Blueprint $table) {
            $table->dropForeign('[lecturer_track_presetting_id]');
            $table->dropColumn('lecturer_track_presetting_id');
            
        });

        Schema::dropIfExists('lecturer_track_presetting');
    }
}
