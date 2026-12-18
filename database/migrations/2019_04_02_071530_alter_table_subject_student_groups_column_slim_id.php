<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableSubjectStudentGroupsColumnSlimId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('subject_student_groups', function (Blueprint $table) {
            $table->unsignedBigInteger('slim_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::table('subject_student_groups', function (Blueprint $table) {
            $table->dropColumn('slim_id');
        });
    }
}
