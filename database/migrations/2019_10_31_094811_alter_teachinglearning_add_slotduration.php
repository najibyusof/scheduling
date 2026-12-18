<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTeachinglearningAddSlotduration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('teaching_learnings', function (Blueprint $table) {
           $table->bigInteger('slot_duration')->nullable()->after('class_activity_id'); 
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
            $table->dropColumn('slot_duration');
        });
    }
}
