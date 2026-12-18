<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubjectActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subject_activities', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('patern_id');
            $table->unsignedBigInteger('study_mode_id');
            $table->unsignedBigInteger('activity_id');
            $table->bigInteger('frequency');
            $table->timestamps();

            $table->foreign("subject_id")->references("id")->on("subject");
            $table->foreign("patern_id")->references("id")->on("paterns");
            $table->foreign("study_mode_id")->references("id")->on("study_modes");
            $table->foreign("activity_id")->references("id")->on("teaching_learnings");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('subject_activities');
    }
}
