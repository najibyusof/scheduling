<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableGroupLecturerTeachingLearning extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('teaching_learnings', function (Blueprint $table) {
            $table->unsignedBigInteger('slim_id')->nullable();
        });

        Schema::table('class_activities', function (Blueprint $table) {
            $table->unsignedBigInteger('slim_id')->nullable();
        });

        Schema::table('educator', function (Blueprint $table) {
            $table->unsignedBigInteger('slim_id')->nullable();
        });

        Schema::table('faculty', function (Blueprint $table) {
            $table->unsignedBigInteger('slim_id')->nullable();
        });

        Schema::table('group', function (Blueprint $table) {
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
        Schema::table('teaching_learnings', function (Blueprint $table) {
            $table->dropColumn('slim_id');
        });

        Schema::table('class_activities', function (Blueprint $table) {
            $table->dropColumn('slim_id');
        });

        Schema::table('educator', function (Blueprint $table) {
            $table->dropColumn('slim_id');
        });

        Schema::table('faculty', function (Blueprint $table) {
            $table->dropColumn('slim_id');
        });

        Schema::table('group', function (Blueprint $table) {
            $table->dropColumn('slim_id');
        });
    }
}
