<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterAcademicCalendersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('academic_calendar', function (Blueprint $table) {
            $table->string('academic_calendar_name',200)->nullable()->change();
            $table->text('academic_calendar_description')->nullable()->change();
            $table->dropColumn('academic_calendar_year');
            $table->unsignedBigInteger('academic_calendar_year_id')->nullable()->after('academic_calendar_description');
            $table->unsignedBigInteger('program_id')->nullable()->change();
            $table->unsignedBigInteger('academic_session_id')->nullable()->change();

            $table->foreign('academic_calendar_year_id')->references('id')->on('year');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('academic_calendar', function (Blueprint $table) {
            $table->dropForeign(['academic_calendar_year_id']);

            $table->unsignedBigInteger('academic_session_id')->change();
            $table->unsignedBigInteger('program_id')->change();
            $table->dropColumn('academic_calendar_year_id');
            $table->integer('academic_calendar_year');
            $table->text('academic_calendar_description')->change();
            $table->string('academic_calendar_name',200)->change();
        });
    }
}
