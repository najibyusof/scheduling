<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExaminationDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('examination_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('examinations_id',15);
            $table->string('examination_course_id',15);
            $table->date('slot_date')->nullable();
            $table->unsignedBigInteger('day_id');
            $table->unsignedBigInteger('slot_id');
            $table->unsignedBigInteger('room_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('subject_exam_papers_id');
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

            $table->foreign("examination_course_id")->references("examination_course_id")->on("examination_courses");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('examination_details');
    }
}
