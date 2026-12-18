<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTimetableAuditsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('timetable_audits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('timetable_courses_id');
            $table->unsignedBigInteger('validation_types_id');
            $table->text('remark')->nullable();
            $table->char('isConflict',1)->default('N');
            $table->timestamps();

            $table->foreign("timetable_courses_id")->references("id")->on("timetable_courses");
            $table->foreign("validation_types_id")->references("id")->on("validation_types");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('timetable_audits');
    }
}
