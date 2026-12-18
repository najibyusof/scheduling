<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeClassesConstraints extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('classes_constraints', function (Blueprint $table) {
            $table->dropColumn('group_capacity');
            $table->dropColumn('prefer_template');
            $table->dropColumn('combine_subject');
            $table->dropColumn('status');
            $table->dropColumn('reason');

            $table->dropForeign(['timeslot_id']);
            $table->dropColumn('timeslot_id');

            $table->dropForeign(['subject_id']);
            $table->dropColumn('subject_id');

            $table->dropForeign(['group_id']);
            $table->dropColumn('group_id');

            $table->dropForeign(['lecturer_id']);
            $table->dropColumn('lecturer_id');

            $table->dropForeign(['teaching_learning_id']);
            $table->dropColumn('teaching_learning_id');

            $table->unsignedBigInteger('class_id');
            $table->foreign('class_id')->references('id')->on('classes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('classes_constraints', function (Blueprint $table) {
            $table->dropForeign("class_id");
            $table->dropColumn('class_id');

            $table->integer('group_capacity');
            $table->string('prefer_template',200)->nullable();
            $table->string('combine_subject',200)->nullable();
            $table->integer('status')->default(0);
            $table->text('reason')->nullable();
            $table->unsignedBigInteger('timeslot_id')->nullable();
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('teaching_learning_id');
            $table->string('lecturer_id',15)->nullable(); 

            $table->foreign('timeslot_id')->references('id')->on('timeslot');
            $table->foreign('subject_id')->references('id')->on('subject');
            $table->foreign("group_id")->references("id")->on("classes");
            $table->foreign("lecturer_id")->references("users_id")->on("users");
            $table->foreign("teaching_learning_id")->references("id")->on("teaching_learnings");
        });
    }
}
