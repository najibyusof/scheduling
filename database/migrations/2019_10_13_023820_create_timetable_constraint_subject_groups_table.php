<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTimetableConstraintSubjectGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('timetable_constraint_subject_groups', function (Blueprint $table) {
            $table->unsignedBigInteger('id');
            $table->unsignedBigInteger('timetable_courses_id');
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('day_id');
            $table->unsignedBigInteger('slot_id');
            $table->integer('status')->default(0);
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->foreign('timetable_courses_id')->references('id')->on('timetable_courses');
            $table->foreign("group_id")->references("id")->on("subject_student_groups");
            $table->foreign("day_id")->references("id")->on("calendar_day");
            $table->foreign("slot_id")->references("id")->on("slots");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('timetable_constraint_subject_groups');
    }
}
