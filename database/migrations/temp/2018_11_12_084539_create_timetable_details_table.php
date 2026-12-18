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
            $table->increments('id');
            $table->string('timetables_id',15);
            $table->unsignedInteger('day_id');
            $table->unsignedInteger('slot_id');
            $table->unsignedInteger('room_id');
            $table->unsignedInteger('subject_id');
            $table->unsignedInteger('group_id');
            $table->unsignedInteger('lecturer_id');
            $table->unsignedInteger('class_activity_id');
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

            $table->foreign("created_by")->references("users_id")->on("users");
            $table->foreign("updated_by")->references("users_id")->on("users");
            $table->foreign("approved_by")->references("users_id")->on("users");
            $table->foreign("rejected_by")->references("users_id")->on("users");
            $table->foreign("day_id")->references("id")->on("calendar_day");
            $table->foreign("slot_id")->references("id")->on("slots");
            $table->foreign("room_id")->references("id")->on("calendar_day");
            $table->foreign("group_id")->references("id")->on("group");
            $table->foreign("subject_id")->references("id")->on("subject");
            $table->foreign("lecturer_id")->references("id")->on("educator");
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
