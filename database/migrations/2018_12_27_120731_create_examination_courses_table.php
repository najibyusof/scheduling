<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExaminationCoursesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('examination_courses', function (Blueprint $table) {
            $table->string('examination_course_id',15)->primary();
            $table->string('examinations_id',15);
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('subject_exam_papers_id');
            $table->integer('priority')->default(999);
            $table->time('prefer_start_time')->nullable();
            $table->date('prefer_date')->nullable();
            $table->string('prefer_room',100)->nullable();
            $table->string('invigilator',100)->nullable();
            $table->integer('status')->default(0);
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->foreign('examinations_id')->references('examinations_id')->on('examinations');
            $table->foreign('subject_id')->references('id')->on('subject');
            $table->foreign('subject_exam_papers_id')->references('id')->on('subject_exam_papers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('examination_courses');
    }
}
