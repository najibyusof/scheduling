<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConstraintTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('constraint_type', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('constraint_type_name',50);
            $table->text('constraint_type_description');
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
        Schema::dropIfExists('constraint_type');
    }
}
