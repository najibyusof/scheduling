<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAcademicSessionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('academic_session', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('academic_session_name',50);
            $table->string('academic_session_description');
            $table->date('start_date');
            $table->date('end_date');
            $table->char('isActive',1)->default('Y');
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
        Schema::dropIfExists('academic_session');
    }
}
