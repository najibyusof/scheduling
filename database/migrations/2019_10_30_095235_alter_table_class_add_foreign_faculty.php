<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableClassAddForeignFaculty extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('classes', function (Blueprint $table){
            $table->unsignedBigInteger('faculty_id')->after('academicsession_id')->nullable();
            $table->unsignedBigInteger('campus_id')->after('academicsession_id')->nullable();
            $table->foreign('faculty_id')->references('id')->on('faculty');
            $table->foreign('campus_id')->references('id')->on('campus');
        });
    }

    /**
     * Reverse the migrations.
     
     * @return void
     */
    public function down()
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            $table->dropColumn('faculty_id');
            $table->dropForeign(['campus_id']);
            $table->dropColumn('campus_id');
        });
    }
}
