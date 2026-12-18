<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAuditTrailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('audit_trails_presetting', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->text('msg')->nullable();
            $table->timestamps();
        });
        Schema::create('audit_trails', function (Blueprint $table) {
            $table->string('audit_trail_id',15)->primary();
            $table->string('audit_trail_component')->nullable();
            $table->string('audit_trail_action')->nullable();
            $table->string('audit_trail_data_id')->nullable();
            $table->string('audit_trail_data_name')->nullable();
            $table->text('audit_trail_desc')->nullable();
            $table->string('users_id')->nullable();
            $table->timestamps();

            $table->foreign('users_id')->references('users_id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('audit_trails');
        Schema::dropIfExists('audit_trails_presetting');
    }
}
