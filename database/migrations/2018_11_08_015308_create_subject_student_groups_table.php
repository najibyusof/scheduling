<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubjectStudentGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subject_student_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('academic_session_id');
            $table->integer('group_capacity');
            $table->unsignedBigInteger('lecturer_id');
            $table->unsignedBigInteger('teaching_learning_id');
            $table->integer('frequency');
            $table->char('isActive',1)->default('Y');
            $table->timestamps();

            $table->foreign("subject_id")->references("id")->on("subject");
            $table->foreign("academic_session_id")->references("id")->on("academic_session");
            $table->foreign("group_id")->references("id")->on("group");
            $table->foreign("teaching_learning_id")->references("id")->on("teaching_learnings");
            $table->foreign("lecturer_id")->references("id")->on("educator");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('subject_student_groups');
    }
}
