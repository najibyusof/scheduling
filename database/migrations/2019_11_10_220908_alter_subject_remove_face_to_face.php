<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterSubjectRemoveFaceToFace extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subject', function (Blueprint $table) {
            $table->dropColumn('facetoface');
            $table->dropColumn('nonfacetoface');
            $table->dropColumn('slim_id');
            $table->dropColumn('credit_hour');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subject', function (Blueprint $table) {
            $table->integer('facetoface')->after('subject_description')->nullable();
            $table->integer('nonfacetoface')->after('facetoface')->nullable();
            $table->bigInteger('slim_id')->after('nonfacetoface')->nullable();
            $table->integer('credit_hour')->after('slim_id')->nullable();
        });
    }
}
