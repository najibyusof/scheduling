<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTimetableDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('timetable_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('timetables_id',15);
            $table->unsignedBigInteger('timetable_courses_id');
            $table->date('slot_date')->nullable();
            $table->unsignedBigInteger('day_id');
            $table->unsignedBigInteger('slot_id');
            $table->unsignedBigInteger('room_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('group_id');
            $table->string('lecturer_id',15);
            $table->unsignedBigInteger('class_activity_id');
            $table->string('created_by');
            $table->string('updated_by');
            $table->string('approved_by')->nullable();
            $table->string('rejected_by')->nullable();
            $table->timestamp('approve_date')->nullable();
            $table->timestamp('reject_date')->nullable();
            $table->text('approve_notes')->nullable();
            $table->text('reject_reason')->nullable();
            $table->char('isActive',1)->default('Y');
            $table->timestamps();

            $table->foreign("timetable_courses_id")->references("id")->on("timetable_courses");
            $table->foreign("created_by")->references("users_id")->on("users");
            $table->foreign("updated_by")->references("users_id")->on("users");
            $table->foreign("approved_by")->references("users_id")->on("users");
            $table->foreign("rejected_by")->references("users_id")->on("users");
            $table->foreign("day_id")->references("id")->on("calendar_day");
            $table->foreign("slot_id")->references("id")->on("slots");
            $table->foreign("room_id")->references("id")->on("room");
            $table->foreign("group_id")->references("id")->on("classes");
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
        Schema::dropIfExists('timetable_details');
    }
}
