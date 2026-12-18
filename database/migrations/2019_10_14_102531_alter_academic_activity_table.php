<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterAcademicActivityTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('academic_calendar_activity', function (Blueprint $table) {
            $table->text('academic_calendar_activity_description')->nullable()->change();
            $table->string('text_color')->nullable();
            $table->char('student_visible')->default('Y');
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
        Schema::table('academic_calendar_activity', function (Blueprint $table) {
            $table->dropColumn('isActive');
            $table->dropColumn('student_visible');
            $table->dropColumn('text_color');
            $table->text('academic_calendar_activity_description')->change();
        });
    }
}
