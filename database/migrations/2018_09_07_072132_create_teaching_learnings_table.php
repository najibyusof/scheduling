<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTeachingLearningsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('teaching_learnings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name',50);
            $table->text('description');
            $table->unsignedBigInteger('class_activity_id');
            $table->integer('slot_require');
            $table->char('isActive',1)->default('Y');
            $table->timestamps();

            $table->foreign('class_activity_id')->references('id')->on('class_activities');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('teaching_learnings');
    }
}
