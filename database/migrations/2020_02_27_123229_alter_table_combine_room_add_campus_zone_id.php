<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableCombineRoomAddCampusZoneId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('combine_room', function (Blueprint $table) {
            $table->unsignedBigInteger('campus_id')->nullable();
            $table->unsignedBigInteger('faculty_id')->after('campus_id')->nullable();
            $table->foreign('campus_id')->references('id')->on('campus');
            $table->foreign('faculty_id')->references('id')->on('zone');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('combine_room', function (Blueprint $table) {
            $table->dropForeign(['campus_id']);
            $table->dropColumn('campus_id');
            $table->dropForeign(['faculty_id']);
            $table->dropColumn('faculty_id');
        });
    }
}
