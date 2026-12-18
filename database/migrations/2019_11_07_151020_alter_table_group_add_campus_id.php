<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableGroupAddCampusId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('group', function (Blueprint $table) {
            $table->unsignedBigInteger('campus_id')->nullable();
            $table->string('group_description')->nullable()->change();
            $table->unsignedBigInteger('role_id')->nullable();
            $table->unsignedBigInteger('user_campus_id')->nullable();
            $table->unsignedBigInteger('user_faculty_id')->nullable();

            $table->foreign('role_id')->references('id')->on('roles');
            $table->foreign('user_campus_id')->references('id')->on('campus');
            $table->foreign('user_faculty_id')->references('id')->on('zone');
            $table->foreign('campus_id')->references('id')->on('campus');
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
            $table->dropForeign(['campus_id']);
            $table->string('group_description')->nullable(false)->change();
            $table->dropForeign(['role_id']);
            $table->dropForeign(['user_campus_id']);
            $table->dropForeign(['user_faculty_id']);

            $table->dropColumn('role_id');
            $table->dropColumn('user_campus_id');
            $table->dropColumn('user_faculty_id');
            $table->dropColumn('campus_id');
        });
    }
}
