<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEventOwnersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('event_owner', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('event_owner_name',50);
            $table->text('event_owner_description');
            $table->timestamps();
            $table->char('isActive',1)->default('Y');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('event_owner');
    }
}
