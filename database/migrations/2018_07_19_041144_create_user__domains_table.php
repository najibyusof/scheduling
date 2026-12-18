<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserDomainsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_domain', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('users_id',15)->references('users_id')->on('users');
            $table->unsignedBigInteger('domain_id')->references('id')->on('domain');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users_domain');
    }
}
