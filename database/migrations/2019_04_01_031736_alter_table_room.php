<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableRoom extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('room', function (Blueprint $table) {
            $table->unsignedBigInteger('sms_id')->nullable();
        });
        Schema::table('campus', function (Blueprint $table) {
            $table->unsignedBigInteger('sms_id')->nullable();
        });
        Schema::table('zone', function (Blueprint $table) {
            $table->unsignedBigInteger('sms_id')->nullable();
            $table->string('code')->nullable()->change();
        });
        Schema::table('building', function (Blueprint $table) {
            $table->unsignedBigInteger('sms_id')->nullable();
            $table->string('code')->nullable()->change();
        });
        Schema::table('level', function (Blueprint $table) {
            $table->unsignedBigInteger('sms_id')->nullable();
            $table->string('code')->nullable()->change();
        });
        Schema::table('suitability', function (Blueprint $table) {
            $table->unsignedBigInteger('sms_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('suitability', function (Blueprint $table) {
            $table->dropColumn('sms_id');
        });
        Schema::table('level', function (Blueprint $table) {
            $table->string('code',3)->change();
            $table->dropColumn('sms_id');
        });
        Schema::table('building', function (Blueprint $table) {
            $table->string('code',3)->change();
            $table->dropColumn('sms_id');
        });
        Schema::table('zone', function (Blueprint $table) {
            $table->string('code',3)->change();
            $table->dropColumn('sms_id');
        });
        Schema::table('campus', function (Blueprint $table) {
            $table->dropColumn('sms_id');
        });
        Schema::table('room', function (Blueprint $table) {
            $table->dropColumn('sms_id');
        });
    }
}
