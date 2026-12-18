<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClassesConstraints extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('classes_constraints', function (Blueprint $table){
            $table->bigIncrements('id');
            $table->unsignedBigInteger('timeslot_id')->nullable();
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('group_id');
            $table->integer('group_capacity');
            $table->string('lecturer_id',15)->nullable();
            $table->unsignedBigInteger('teaching_learning_id');
            $table->string('prefer_template',200)->nullable();
            $table->time('prefer_start_time')->nullable();
            $table->time('prefer_end_time')->nullable();
            $table->string('prefer_day',20)->nullable();
            $table->string('prefer_room',100)->nullable();
            $table->string('combine_subject',200)->nullable();
            $table->char('block_slot',1)->default('N');
            $table->char('same_day',1)->default('N');
            $table->integer('status')->default(0);
            $table->integer('priority')->default(20);
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->foreign('timeslot_id')->references('id')->on('timeslot');
            $table->foreign('subject_id')->references('id')->on('subject');
            $table->foreign("group_id")->references("id")->on("classes");
            $table->foreign("lecturer_id")->references("users_id")->on("users");
            $table->foreign("teaching_learning_id")->references("id")->on("teaching_learnings");

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('classes_constraints');
    }
}
