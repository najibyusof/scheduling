<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterUsersAddShortname extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('shortname')->nullable()->after('email');
            $table->unsignedBigInteger('role_id')->nullable()->after('shortname');
            $table->unsignedBigInteger('campus_id')->nullable()->after('role_id');
            $table->unsignedBigInteger('current_role')->nullable()->after('campus_id');
            $table->unsignedBigInteger('current_campus')->nullable()->after('current_role');

            $table->foreign('role_id')->references('id')->on('roles');
            $table->foreign('campus_id')->references('id')->on('campus');
            $table->foreign('current_role')->references('id')->on('roles');
            $table->foreign('current_campus')->references('id')->on('campus');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['campus_id']);
            $table->dropForeign(['current_role']);
            $table->dropForeign(['current_campus']);

            $table->dropColumn('shortname');
            $table->dropColumn('role_id');
            $table->dropColumn('campus_id');
            $table->dropColumn('current_role');
            $table->dropColumn('current_campus');
        });
    }
}
