<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Libraries\Doctrine\CharType;
use Doctrine\DBAL\Types\Type;

class AlterSubjectExamPapersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subject_exam_papers', function (Blueprint $table) {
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
        Schema::table('subject_exam_papers', function (Blueprint $table) {
            $table->dropColumn('slim_id');
        });
    }
}
