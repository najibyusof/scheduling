<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClassesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('study_mode_id');
            $table->string('lecturer_id',15);
            $table->string('classes_name',50);
            $table->string('classes_code',50);
            $table->text('classes_description');
            $table->unsignedBigInteger('teaching_learning_id');
            $table->integer('frequency');
            $table->integer('capacity');
            $table->unsignedBigInteger('academicsession_id')->nullable();
            $table->char('isActive',1)->default('Y');
            $table->timestamps();

            $table->foreign("subject_id")->references("id")->on("subject");
            $table->foreign("study_mode_id")->references("id")->on("study_modes");
            $table->foreign("lecturer_id")->references("users_id")->on("users");
            $table->foreign("teaching_learning_id")->references("id")->on("teaching_learnings");
            $table->foreign("academicsession_id")->references("id")->on("academic_session");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('classes');
    }
}
