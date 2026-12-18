<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubjectLecturersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subject_lecturers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('subject_id');
            $table->string('lecturer_id',15);
            $table->unsignedBigInteger('class_activity_id');
            $table->char('isActive',1)->default('Y');
            $table->timestamps();

            $table->foreign("subject_id")->references("id")->on("subject");
            $table->foreign("lecturer_id")->references("users_id")->on("users");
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
        Schema::dropIfExists('subject_lecturers');
    }
}
