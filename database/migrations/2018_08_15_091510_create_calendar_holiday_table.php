<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCalendarHolidayTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('calendar_holiday', function (Blueprint $table) {
            $table->string('calendar_holiday_id',15);
            $table->unsignedBigInteger('holiday_id')->references('id')->on('holiday');
            $table->integer('holiday_year');
            $table->date('holiday_start_date');
            $table->date('holiday_end_date');
            $table->timestamps();

            $table->primary('calendar_holiday_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('calendar_holiday');
    }
}
