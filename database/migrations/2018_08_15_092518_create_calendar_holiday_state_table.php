<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCalendarHolidayStateTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('calendar_holiday_state', function (Blueprint $table) {
            $table->string('calendar_holiday_state_id',15);
            $table->string('calendar_holiday_id',15)->references('calendar_holiday_id')->on('calendar_holiday');
            $table->string('state_code')->references('state_code')->on('state');

            $table->primary('calendar_holiday_state_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('calendar_holiday_state');
    }
}
