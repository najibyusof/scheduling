<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTimetableProcessStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('timetable_process_statuses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('timetables_id',15);
            $table->integer('total_data')->default(0);
            $table->integer('total_process')->default(0);
            $table->integer('status_process')->default(0);
            $table->datetime('start_time');
            $table->datetime('end_time')->nullable();
            $table->unsignedBigInteger('current_data_process')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign("timetables_id")->references("timetables_id")->on("timetables");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('timetable_process_statuses');
    }
}
