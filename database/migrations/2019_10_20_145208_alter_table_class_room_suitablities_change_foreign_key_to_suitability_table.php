<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableClassRoomSuitablitiesChangeForeignKeyToSuitabilityTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('class_room_suitabilities', function (Blueprint $table) {
            $table->dropForeign(['room_suitabilities_id']);
            $table->dropColumn('room_suitabilities_id');

            $table->unsignedBigInteger('suitabilities_id')->nullable();
            $table->foreign('suitabilities_id')->references('id')->on('suitability');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('class_room_suitabilities', function (Blueprint $table) {
            $table->dropForeign(['suitabilities_id']);
            $table->dropColumn('suitabilities_id');

            $table->unsignedBigInteger('room_suitabilities_id')->nullable();
            $table->foreign('room_suitabilities_id')->references('id')->on('room_suitabilities');
        });
    }
}
