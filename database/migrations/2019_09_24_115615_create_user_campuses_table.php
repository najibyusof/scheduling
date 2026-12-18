<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserCampusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_campus', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('users_id',15);
            $table->unsignedBigInteger('campus_id');
            $table->timestamps();

            $table->foreign("campus_id")->references("id")->on("campus");
            $table->foreign("users_id")->references("users_id")->on("users");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_campuses');
    }
}
