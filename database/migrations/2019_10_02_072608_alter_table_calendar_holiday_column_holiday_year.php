<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableCalendarHolidayColumnHolidayYear extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('calendar_holiday', function (Blueprint $table) {
            //
            $table->dropColumn('holiday_year');
            $table->string('holiday_year_id')->references('id')->on('year');
            $table->char('isActive')->default('Y');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('calendar_holiday', function (Blueprint $table) {
            //
            $table->dropColumn('holiday_year_id');
            $table->integer('holiday_year');
            $table->dropColumn('isActive');
        });
    }
}
