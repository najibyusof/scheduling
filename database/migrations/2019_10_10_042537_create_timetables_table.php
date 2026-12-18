<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTimetablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('timetables', function (Blueprint $table) {
            $table->string('timetables_id',15)->primary();
            $table->string('name',50);
            $table->text('description');
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedBigInteger('timeslot_id');
            $table->string('timetabletype');
            $table->unsignedBigInteger('academicsession_id')->nullable();
            //$table->unsignedBigInteger('faculty_id')->nullable();
            //$table->unsignedBigInteger('program_id')->nullable();
            //$table->unsignedBigInteger('study_plan_id')->nullable();
            $table->integer('slotspace')->default(0);
            $table->integer('randomtime')->default(0);
            $table->integer('randomday')->default(0);
            $table->integer('randomspace')->default(0);
            $table->string('created_by');
            $table->timestamps();

            $table->foreign("timeslot_id")->references("id")->on("timeslot");
            $table->foreign("created_by")->references("users_id")->on("users");
            //$table->foreign("faculty_id")->references("id")->on("faculty");
            //$table->foreign("program_id")->references("id")->on("program");
            //$table->foreign("study_plan_id")->references("id")->on("study_plans");
            $table->foreign("academicsession_id")->references("id")->on("academic_session");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('timetables');
    }
}
