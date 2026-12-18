<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Libraries\Doctrine\CharType;
use Doctrine\DBAL\Types\Type;

class AlterSubjectTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
    {
        Schema::table('subject', function (Blueprint $table) {
            $table->string('subject_name')->change();
            $table->integer('credit_hour')->nullable();
            $table->unsignedBigInteger('slim_id')->nullable();
            $table->string('subject_code',50)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subject', function (Blueprint $table) {
            $table->string('subject_name',50)->change();
            $table->dropColumn('credit_hour');
            $table->dropColumn('slim_id');
            $table->string('subject_code',10)->change();
        });
    }
}
