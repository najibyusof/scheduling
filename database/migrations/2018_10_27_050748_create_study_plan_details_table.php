<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudyPlanDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('study_plan_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('study_plan_id');
            $table->unsignedBigInteger('semester_id');
            $table->unsignedBigInteger('subject_id');
            $table->char('isActive')->default('Y');
            $table->timestamps();

            $table->foreign("study_plan_id")->references("id")->on("study_plans");
            $table->foreign("semester_id")->references("id")->on("semester");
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
        Schema::dropIfExists('study_plan_details');
    }
}
