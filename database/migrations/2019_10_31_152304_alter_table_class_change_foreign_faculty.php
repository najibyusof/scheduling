<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableClassChangeForeignFaculty extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('classes', function (Blueprint $table){
            $table->dropForeign(['faculty_id']);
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
        Schema::table('classes', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            $table->foreign('faculty_id')->references('id')->on('faculty');
        });
    }
}
