<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subject', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('faculty_id');
            $table->char('subject_code',10);
            $table->string('subject_name',50);
            $table->string('subject_description');
            $table->integer('facetoface');
            $table->integer('nonfacetoface');
            $table->char('over_recess_hour',1)->default('N');
            $table->char('morning_slot_only',1)->default('N');
            $table->char('afternoon_slot_only',1)->default('N');
            $table->char('isActive',1)->default('Y');
            $table->timestamps();

            $table->foreign("faculty_id")->references("id")->on("faculty");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('subject');
    }
}
