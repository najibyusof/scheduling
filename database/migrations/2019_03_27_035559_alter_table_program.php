<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Libraries\Doctrine\CharType;
use Doctrine\DBAL\Types\Type;

class AlterTableProgram extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
    {
        Schema::table('program', function (Blueprint $table) {
            $table->unsignedBigInteger('slim_id')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('program', function (Blueprint $table) {
            $table->dropcolumn('slim_id');

        });
    }
}
