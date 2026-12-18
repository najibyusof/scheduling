<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterAddFieldsToGroup extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('group', function (Blueprint $table) {
            $table->unsignedBigInteger('faculty_id')->after('id')->nullable();
            $table->unsignedBigInteger('study_mode_id')->after('program_id')->nullable();
            $table->unsignedBigInteger('group_status_id')->after('group_name')->nullable();
            $table->bigInteger('capacity')->after('group_status_id');

            $table->foreign('faculty_id')->references('id')->on('zone');
            $table->foreign('study_mode_id')->references('id')->on('study_modes');
            $table->foreign('group_status_id')->references('id')->on('student_group_statuses');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('group', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            $table->dropForeign(['study_mode_id']);
            $table->dropForeign(['group_status_id']);

            $table->dropColumn('faculty_id');
            $table->dropColumn('study_mode_id');
            $table->dropColumn('group_status_id');
            $table->dropColumn('capacity');
        });
    }
}
