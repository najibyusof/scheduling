<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableFacultyRenameColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('faculty', function(Blueprint $table){
            $table->renameColumn('faculty_name','faculty_code');
            $table->renameColumn('faculty_description','faculty_name');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('faculty', function (Blueprint $table) {
            $table->renameColumn('faculty_name','faculty_description');
            $table->renameColumn('faculty_code','faculty_name');
        });        
    }
}