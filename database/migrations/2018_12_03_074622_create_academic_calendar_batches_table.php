<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAcademicCalendarBatchesTable extends Migration
{
    /**
 * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('academic_calendar_batches', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('academic_calendar_id',15);
            $table->unsignedBigInteger('batch_id');
            $table->timestamps();

            $table->foreign("academic_calendar_id")->references("academic_calendar_id")->on("academic_calendar");
            $table->foreign("batch_id")->references("id")->on("batches");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('academic_calendar_batches');
    }
}
