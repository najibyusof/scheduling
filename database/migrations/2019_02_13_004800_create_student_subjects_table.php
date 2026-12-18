<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudentSubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_subjects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('student_name',100);
            $table->string('student_id',20);
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('subject_id');
            $table->timestamps();

            $table->foreign("program_id")->references("id")->on("program");
            $table->foreign("subject_id")->references("id")->on("subject");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_subjects');
    }
}
