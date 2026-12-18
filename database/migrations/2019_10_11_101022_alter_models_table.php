<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('models', function(Blueprint $table){
            $table->bigInteger('component_no')->nullable()->after('module');
            $table->string('sub_components_name')->nullable()->after('sub_components_no');
            $table->string('route')->nullable()->after('sub_components');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('models', function(Blueprint $table){
            $table->dropColumn('component_no');
            $table->dropColumn('sub_components_name');
            $table->dropColumn('route');
        });
    }
}
