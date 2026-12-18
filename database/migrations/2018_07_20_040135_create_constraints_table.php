<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConstraintsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('constraint', function (Blueprint $table) {
            $table->string('constraint_id', 15);
            $table->string('constraint_name', 100);
            $table->text('constraint_description');
            $table->string('constraint_function_name', 50);
            $table->unsignedBigInteger('constraint_type_id')->references('id')->on('constraint_type');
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
        Schema::dropIfExists('constraint');
    }
}
